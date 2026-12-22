<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\BodyMember;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Member;
use App\Models\Notice;
use App\Models\SocialLink;
use Illuminate\Http\JsonResponse;

/** Read-only, public data for the Next.js website. Never exposes member contact details. */
class PublicDataController extends Controller
{
    public function activities(): JsonResponse
    {
        return response()->json(Activity::query()->where('is_published', true)
            ->orderByDesc('activity_date')->paginate(12)
            ->through(fn (Activity $a) => $this->activity($a)));
    }

    public function activityShow(string $slug): JsonResponse
    {
        $activity = Activity::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return response()->json($this->activity($activity) + ['description' => $activity->description]);
    }

    private function activity(Activity $activity): array
    {
        return [
            'slug' => $activity->slug,
            'title' => $activity->title,
            'category' => $activity->category,
            'summary' => $activity->summary,
            'location' => $activity->location,
            'date' => $activity->activity_date?->toDateString(),
            'status' => $activity->status,
            'beneficiaries' => $activity->beneficiaries,
            'volunteers' => $activity->volunteers,
            'cover_url' => $activity->cover_path ? asset('storage/'.$activity->cover_path) : null,
        ];
    }

    public function body(): JsonResponse
    {
        $rows = BodyMember::query()->with('member:id,photo_path')
            ->where('is_active', true)->where('show_on_website', true)
            ->orderBy('sort_order')->orderBy('name')->get()
            ->map(fn (BodyMember $b) => [
                'name' => $b->name,
                'designation' => $b->designation,
                'body_type' => $b->body_type,
                'body_label' => BodyMember::BODY_TYPES[$b->body_type] ?? $b->body_type,
                'bio' => $b->bio,
                'term_start' => $b->term_start?->toDateString(),
                'term_end' => $b->term_end?->toDateString(),
                'photo_url' => ($p = $b->photo_path ?: $b->member?->photo_path) ? asset('storage/'.$p) : null,
            ]);

        return response()->json(['data' => $rows]);
    }

    public function notices(): JsonResponse
    {
        return response()->json(['data' => Notice::query()->where('show_on_website', true)->latest()->take(20)->get()
            ->map(fn (Notice $n) => ['id' => $n->id, 'title' => $n->title, 'body' => $n->body, 'link' => $n->link, 'date' => $n->created_at->toDateString()])]);
    }

    public function socialLinks(): JsonResponse
    {
        return response()->json(['data' => SocialLink::query()->where('is_active', true)->orderBy('sort_order')
            ->get(['platform', 'label', 'url'])]);
    }

    public function campaigns(): JsonResponse
    {
        return response()->json(['data' => DonationCampaign::query()->where('is_active', true)->latest()->get()
            ->filter->isOpen()->values()->map(fn (DonationCampaign $c) => $this->campaign($c))]);
    }

    public function campaignShow(string $slug): JsonResponse
    {
        $campaign = DonationCampaign::query()->where('slug', $slug)->firstOrFail();

        $recent = $campaign->donations()->where('payment_status', 'paid')->latest('paid_at')->take(10)->get()
            ->map(fn (Donation $d) => ['name' => $d->is_anonymous ? 'हितचिंतक' : $d->donor_name, 'amount' => (float) $d->amount, 'date' => $d->paid_at?->toDateString()]);

        return response()->json($this->campaign($campaign) + ['recent_donors' => $recent]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'members' => Member::query()->where('status', 'active')->count(),
            'activities' => Activity::query()->where('is_published', true)->count(),
            'beneficiaries' => (int) Activity::query()->where('is_published', true)->sum('beneficiaries'),
            'volunteers' => (int) Activity::query()->where('is_published', true)->sum('volunteers'),
        ]);
    }

    private function campaign(DonationCampaign $c): array
    {
        return [
            'slug' => $c->slug,
            'title' => $c->title,
            'description' => $c->description,
            'goal_amount' => $c->goal_amount ? (float) $c->goal_amount : null,
            'raised' => $c->raised(),
            'min_amount' => (float) $c->min_amount,
            'suggested_amounts' => $c->suggestedAmounts(),
            'ends_on' => $c->ends_on?->toDateString(),
            'is_open' => $c->isOpen(),
            'cover_url' => $c->cover_path ? asset('storage/'.$c->cover_path) : null,
            'donate_url' => $c->publicUrl(),
        ];
    }
}
