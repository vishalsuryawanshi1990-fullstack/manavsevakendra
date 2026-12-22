<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\BodyMember;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BodyMemberController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $showPast = $request->boolean('past');

        $bodies = BodyMember::query()
            ->when(! $showPast, fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->groupBy('body_type');

        return view('admin.body.index', compact('bodies', 'showPast'));
    }

    public function create(): View
    {
        return $this->form(new BodyMember(['body_type' => 'executive', 'is_active' => true, 'show_on_website' => true, 'term_start' => now()]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storeUpload($request, 'photo', 'body-photos');
        BodyMember::query()->create($data);

        return redirect()->route('admin.body.index')->with('status', __('पदाधिकारी जोडले.'));
    }

    public function edit(BodyMember $body): View
    {
        return $this->form($body);
    }

    public function update(Request $request, BodyMember $body): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storeUpload($request, 'photo', 'body-photos', $body->photo_path ?: $body->member?->photo_path);
        $body->update($data);

        return redirect()->route('admin.body.index')->with('status', __('पदाधिकारी माहिती अद्ययावत झाली.'));
    }

    public function destroy(BodyMember $body): RedirectResponse
    {
        $body->delete();

        return redirect()->route('admin.body.index')->with('status', __('पदाधिकारी हटवले.'));
    }

    private function form(BodyMember $body): View
    {
        return view('admin.body.form', [
            'body' => $body,
            'members' => Member::query()->where('status', 'active')->orderBy('full_name')->get(['id', 'full_name', 'member_number']),
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'name' => 'required_without:member_id|nullable|string|max:255',
            'designation' => 'required|string|max:100',
            'body_type' => ['required', Rule::in(array_keys(BodyMember::BODY_TYPES))],
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string|max:2000',
            'term_start' => 'nullable|date',
            'term_end' => 'nullable|date|after_or_equal:term_start',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|max:5120',
        ]);
        unset($data['photo']);

        // Linking an existing member fills in any contact details left blank.
        if (! empty($data['member_id'])) {
            $member = Member::query()->find($data['member_id']);
            $data['name'] = $data['name'] ?: $member->full_name;
            $data['mobile'] = $data['mobile'] ?: $member->mobile;
            $data['email'] = $data['email'] ?: $member->email;
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_website'] = $request->boolean('show_on_website');

        return $data;
    }
}
