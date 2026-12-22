<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $query = $this->filtered($request);

        if ($request->query('export') === 'csv') {
            return $this->csv('members-'.now()->format('Y-m-d').'.csv',
                [__('सदस्य क्र.'), __('नाव'), __('प्रकार'), __('मोबाईल'), __('व्हॉट्सअॅप'), __('ई-मेल'), __('तालुका'), __('जिल्हा'), __('रक्तगट'), __('सामील दिनांक'), __('स्थिती')],
                $query->cursor()->map(fn (Member $m) => [
                    $m->member_number, $m->full_name, $m->typeLabel(), $m->mobile, $m->whatsapp, $m->email,
                    $m->taluka, $m->district, $m->blood_group, optional($m->joined_on)->format('d-m-Y'), $m->status,
                ])
            );
        }

        return view('admin.members.index', [
            'members' => $query->paginate(25)->withQueryString(),
            'filters' => $request->only(['q', 'type', 'status']),
            'counts' => [
                'active' => Member::query()->where('status', 'active')->count(),
                'inactive' => Member::query()->where('status', 'inactive')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.members.form', ['member' => new Member([
            'member_number' => Member::nextNumber(), 'membership_type' => 'life', 'status' => 'active',
            'joined_on' => now(), 'notify_email' => true, 'notify_whatsapp' => true,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storeUpload($request, 'photo', 'member-photos');
        $member = Member::query()->create($data);

        return redirect()->route('admin.members.show', $member)->with('status', __('सदस्य जोडला.'));
    }

    public function show(Member $member): View
    {
        $member->load(['application', 'donations' => fn ($q) => $q->latest()]);

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        return view('admin.members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $this->validated($request, $member);
        $data['photo_path'] = $this->storeUpload($request, 'photo', 'member-photos', $member->photo_path);
        $member->update($data);

        return redirect()->route('admin.members.show', $member)->with('status', __('सदस्य माहिती अद्ययावत झाली.'));
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('admin.members.index')->with('status', __('सदस्य हटवला.'));
    }

    private function filtered(Request $request)
    {
        $query = Member::query()->orderBy('member_number');

        if ($request->filled('type')) {
            $query->where('membership_type', $request->string('type'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('q')) {
            $search = (string) $request->string('q');
            $query->where(fn ($q) => $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('member_number', 'like', "%{$search}%")
                ->orWhere('mobile', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('district', 'like', "%{$search}%"));
        }

        return $query;
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        $data = $request->validate([
            'member_number' => ['required', 'string', 'max:50', Rule::unique('members', 'member_number')->ignore($member?->id)],
            'full_name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:1000',
            'taluka' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:5',
            'occupation' => 'nullable|string|max:255',
            'membership_type' => ['required', Rule::in(array_keys(Member::TYPES))],
            'joined_on' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string|max:2000',
            'photo' => 'nullable|image|max:5120',
        ]);
        unset($data['photo']);
        $data['notify_email'] = $request->boolean('notify_email');
        $data['notify_whatsapp'] = $request->boolean('notify_whatsapp');

        return $data;
    }
}
