<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\DonationCampaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CampaignController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $campaigns = DonationCampaign::query()
            ->withSum(['donations as raised' => fn ($q) => $q->where('payment_status', 'paid')], 'amount')
            ->withCount(['donations as donors' => fn ($q) => $q->where('payment_status', 'paid')])
            ->latest()->get();

        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        return view('admin.campaigns.form', ['campaign' => new DonationCampaign(['is_active' => true, 'min_amount' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['cover_path'] = $this->storeUpload($request, 'cover', 'campaign-photos');
        $campaign = DonationCampaign::query()->create($data);

        return redirect()->route('admin.campaigns.show', $campaign)->with('status', __('देणगी मोहीम तयार झाली — खालील लिंक शेअर करा.'));
    }

    public function show(DonationCampaign $campaign): View
    {
        return view('admin.campaigns.show', [
            'campaign' => $campaign,
            'raised' => $campaign->raised(),
            'donations' => $campaign->donations()->latest()->paginate(20),
        ]);
    }

    public function edit(DonationCampaign $campaign): View
    {
        return view('admin.campaigns.form', compact('campaign'));
    }

    public function update(Request $request, DonationCampaign $campaign): RedirectResponse
    {
        $data = $this->validated($request, $campaign);
        $data['cover_path'] = $this->storeUpload($request, 'cover', 'campaign-photos', $campaign->cover_path);
        $campaign->update($data);

        return redirect()->route('admin.campaigns.show', $campaign)->with('status', __('मोहीम अद्ययावत झाली.'));
    }

    public function destroy(DonationCampaign $campaign): RedirectResponse
    {
        if ($campaign->donations()->where('payment_status', 'paid')->exists()) {
            return back()->withErrors(['campaign' => __('या मोहिमेत देणग्या जमा आहेत — हटवण्याऐवजी "बंद" करा.')]);
        }

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')->with('status', __('मोहीम हटवली.'));
    }

    private function validated(Request $request, ?DonationCampaign $campaign = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('donation_campaigns', 'slug')->ignore($campaign?->id)],
            'description' => 'nullable|string|max:10000',
            'goal_amount' => 'nullable|numeric|min:1',
            'suggested_amounts' => ['nullable', 'string', 'max:255', 'regex:/^\s*\d+(\s*,\s*\d+)*\s*$/'],
            'min_amount' => 'nullable|numeric|min:1',
            'ends_on' => 'nullable|date',
            'cover' => 'nullable|image|max:5120',
        ], ['slug.regex' => __('लिंक नाव फक्त इंग्रजी लहान अक्षरे, अंक व "-" वापरून लिहा.')]);
        unset($data['cover']);

        $data['slug'] = ($data['slug'] ?? null) ?: ($campaign?->slug ?? $this->uniqueSlug($data['title']));
        $data['min_amount'] = $data['min_amount'] ?? 1;
        $data['suggested_amounts'] = ! empty($data['suggested_amounts']) ? preg_replace('/\s+/', '', $data['suggested_amounts']) : null;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'donate';
        $slug = $base;
        while (DonationCampaign::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }
}
