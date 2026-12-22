@extends('admin.layout')

@section('title', 'सामाजिक कार्य')

@section('content')
    <div class="admin-topbar">
        <h2>सामाजिक कार्य / उपक्रम</h2>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary btn-sm">+ नवीन उपक्रम</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card"><div class="value">{{ $totals->cnt }}</div><div class="label">उपक्रम</div></div>
        <div class="stat-card green"><div class="value">{{ number_format($totals->ben) }}</div><div class="label">लाभार्थी</div></div>
        <div class="stat-card"><div class="value">{{ number_format($totals->vol) }}</div><div class="label">स्वयंसेवक</div></div>
        <div class="stat-card maroon"><div class="value">₹{{ number_format($totals->exp) }}</div><div class="label">खर्च</div></div>
    </div>

    <form method="GET" class="filters card">
        <select name="category">
            <option value="">सर्व वर्ग</option>
            @foreach (\App\Models\Activity::CATEGORIES as $c)
                <option value="{{ $c }}" @selected(($filters['category'] ?? '') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <input type="number" name="year" placeholder="वर्ष" value="{{ $filters['year'] ?? '' }}" />
        <button type="submit" class="btn btn-primary btn-sm">फिल्टर करा</button>
        <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary btn-sm">रीसेट</a>
    </form>

    <div class="card">
        <table>
            <thead><tr><th></th><th>दिनांक</th><th>उपक्रम</th><th>वर्ग</th><th>ठिकाण</th><th>लाभार्थी</th><th>खर्च</th><th>स्थिती</th><th></th></tr></thead>
            <tbody>
                @forelse ($activities as $a)
                    <tr>
                        <td>@if ($a->cover_path)<img class="cover-thumb" src="{{ asset('storage/'.$a->cover_path) }}" alt="" />@endif</td>
                        <td>{{ optional($a->activity_date)->format('d-M-Y') }}</td>
                        <td>{{ $a->title }} @unless ($a->is_published)<span class="badge badge-inactive">अप्रकाशित</span>@endunless</td>
                        <td>{{ $a->category }}</td>
                        <td>{{ $a->location }}</td>
                        <td>{{ number_format($a->beneficiaries) }}</td>
                        <td>₹{{ number_format($a->expense) }}</td>
                        <td><span class="badge badge-{{ $a->status }}">{{ \App\Models\Activity::STATUSES[$a->status] ?? $a->status }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.activities.edit', $a) }}" class="btn btn-secondary btn-sm">संपादन</a>
                            <a href="{{ route('admin.transactions.create', ['type' => 'expense', 'activity' => $a->id]) }}" class="btn btn-secondary btn-sm" title="या उपक्रमाचा खर्च हिशेबात नोंदवा">+ खर्च</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9">अद्याप उपक्रम नोंदवलेले नाहीत.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $activities->links() }}</div>
    </div>
@endsection
