<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.social.index', [
            'links' => SocialLink::query()->orderBy('sort_order')->get(),
            'editing' => request()->filled('edit') ? SocialLink::query()->find(request('edit')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SocialLink::query()->create($this->validated($request));

        return redirect()->route('admin.social.index')->with('status', __('सोशल मीडिया लिंक जोडली.'));
    }

    public function update(Request $request, SocialLink $social): RedirectResponse
    {
        $social->update($this->validated($request));

        return redirect()->route('admin.social.index')->with('status', __('लिंक अद्ययावत झाली.'));
    }

    public function destroy(SocialLink $social): RedirectResponse
    {
        $social->delete();

        return redirect()->route('admin.social.index')->with('status', __('लिंक हटवली.'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'platform' => ['required', Rule::in(array_keys(SocialLink::PLATFORMS))],
            'label' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
