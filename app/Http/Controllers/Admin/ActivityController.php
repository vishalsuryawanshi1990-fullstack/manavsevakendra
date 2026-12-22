<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $query = Activity::query()->orderByDesc('activity_date')->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }
        if ($request->filled('year')) {
            $query->whereYear('activity_date', (int) $request->query('year'));
        }

        $totals = (clone $query)->toBase()
            ->selectRaw('count(*) as cnt, coalesce(sum(beneficiaries),0) as ben, coalesce(sum(volunteers),0) as vol, coalesce(sum(expense),0) as exp')
            ->reorder()->first();

        return view('admin.activities.index', [
            'activities' => $query->paginate(20)->withQueryString(),
            'filters' => $request->only(['category', 'year']),
            'totals' => $totals,
        ]);
    }

    public function create(): View
    {
        return view('admin.activities.form', ['activity' => new Activity(['activity_date' => now(), 'status' => 'completed', 'is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['cover_path'] = $this->storeUpload($request, 'cover', 'activity-photos');
        Activity::query()->create($data);

        return redirect()->route('admin.activities.index')->with('status', __('सामाजिक उपक्रम जोडला.'));
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.form', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $data = $this->validated($request);
        $data['cover_path'] = $this->storeUpload($request, 'cover', 'activity-photos', $activity->cover_path);
        $activity->update($data);

        return redirect()->route('admin.activities.index')->with('status', __('सामाजिक उपक्रम अद्ययावत झाला.'));
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('status', __('सामाजिक उपक्रम हटवला.'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:20000',
            'location' => 'nullable|string|max:255',
            'activity_date' => 'nullable|date',
            'beneficiaries' => 'nullable|integer|min:0',
            'volunteers' => 'nullable|integer|min:0',
            'expense' => 'nullable|numeric|min:0',
            'status' => ['required', Rule::in(array_keys(Activity::STATUSES))],
            'cover' => 'nullable|image|max:5120',
        ]);
        unset($data['cover']);
        $data['beneficiaries'] = (int) ($data['beneficiaries'] ?? 0);
        $data['volunteers'] = (int) ($data['volunteers'] ?? 0);
        $data['expense'] = (float) ($data['expense'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        // Str::slug drops Devanagari entirely, so fall back to a random token for Marathi titles.
        $base = Str::slug($title) ?: 'activity';
        $slug = $base.'-'.Str::lower(Str::random(5));

        while (Activity::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(5));
        }

        return $slug;
    }
}
