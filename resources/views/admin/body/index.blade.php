@extends('admin.layout')

@section('title', __('कार्यकारी मंडळ'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('मंडळ व पदाधिकारी') }}</h2>
        <div class="actions">
            <a href="{{ route('admin.body.index', $showPast ? [] : ['past' => 1]) }}" class="btn btn-secondary btn-sm">{{ $showPast ? __('फक्त सध्याचे') : __('माजी पदाधिकारी सह') }}</a>
            <a href="{{ route('admin.body.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('पदाधिकारी जोडा') }}</a>
        </div>
    </div>

    @forelse (\App\Models\BodyMember::BODY_TYPES as $type => $label)
        @continue(! isset($bodies[$type]))
        <div class="card">
            <h3 style="margin-top:0;">{{ __($label) }}</h3>
            <table>
                <thead><tr><th></th><th>{{ __('नाव') }}</th><th>{{ __('पद') }}</th><th>{{ __('मोबाईल') }}</th><th>{{ __('कार्यकाळ') }}</th><th>{{ __('वेबसाईट') }}</th><th></th></tr></thead>
                <tbody>
                    @foreach ($bodies[$type] as $b)
                        <tr>
                            <td>@if ($p = $b->photo_path ?: $b->member?->photo_path)<img class="thumb" src="{{ asset('storage/'.$p) }}" alt="" />@endif</td>
                            <td>{{ $b->name }} @if ($b->member)<span class="muted">({{ $b->member->member_number }})</span>@endif</td>
                            <td><strong>{{ __($b->designation) }}</strong></td>
                            <td>{{ $b->mobile }}</td>
                            <td>{{ optional($b->term_start)->format('M Y') }} – {{ optional($b->term_end)->format('M Y') ?: __('चालू') }} @unless ($b->is_active)<span class="badge badge-inactive">{{ __('माजी') }}</span>@endunless</td>
                            <td>{{ $b->show_on_website ? '✓' : '—' }}</td>
                            <td><a href="{{ route('admin.body.edit', $b) }}" class="btn btn-secondary btn-sm"><x-icon name="pencil" />{{ __('संपादन') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
    @endforelse

    @if ($bodies->isEmpty())
        <div class="card">{{ __('अद्याप पदाधिकारी जोडलेले नाहीत.') }}</div>
    @endif

    <p class="hint">{{ __('वेबसाईटवर दाखवण्यासाठी API:') }} <code>/api/body</code></p>
@endsection
