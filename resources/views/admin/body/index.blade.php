@extends('admin.layout')

@section('title', 'कार्यकारी मंडळ')

@section('content')
    <div class="admin-topbar">
        <h2>मंडळ व पदाधिकारी</h2>
        <div class="actions">
            <a href="{{ route('admin.body.index', $showPast ? [] : ['past' => 1]) }}" class="btn btn-secondary btn-sm">{{ $showPast ? 'फक्त सध्याचे' : 'माजी पदाधिकारी सह' }}</a>
            <a href="{{ route('admin.body.create') }}" class="btn btn-primary btn-sm">+ पदाधिकारी जोडा</a>
        </div>
    </div>

    @forelse (\App\Models\BodyMember::BODY_TYPES as $type => $label)
        @continue(! isset($bodies[$type]))
        <div class="card">
            <h3 style="margin-top:0;">{{ $label }}</h3>
            <table>
                <thead><tr><th></th><th>नाव</th><th>पद</th><th>मोबाईल</th><th>कार्यकाळ</th><th>वेबसाईट</th><th></th></tr></thead>
                <tbody>
                    @foreach ($bodies[$type] as $b)
                        <tr>
                            <td>@if ($p = $b->photo_path ?: $b->member?->photo_path)<img class="thumb" src="{{ asset('storage/'.$p) }}" alt="" />@endif</td>
                            <td>{{ $b->name }} @if ($b->member)<span class="muted">({{ $b->member->member_number }})</span>@endif</td>
                            <td><strong>{{ $b->designation }}</strong></td>
                            <td>{{ $b->mobile }}</td>
                            <td>{{ optional($b->term_start)->format('M Y') }} – {{ optional($b->term_end)->format('M Y') ?: 'चालू' }} @unless ($b->is_active)<span class="badge badge-inactive">माजी</span>@endunless</td>
                            <td>{{ $b->show_on_website ? '✓' : '—' }}</td>
                            <td><a href="{{ route('admin.body.edit', $b) }}" class="btn btn-secondary btn-sm">संपादन</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
    @endforelse

    @if ($bodies->isEmpty())
        <div class="card">अद्याप पदाधिकारी जोडलेले नाहीत.</div>
    @endif

    <p class="hint">वेबसाईटवर दाखवण्यासाठी API: <code>/api/body</code></p>
@endsection
