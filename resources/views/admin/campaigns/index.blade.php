@extends('admin.layout')

@section('title', __('देणगी मोहीम'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('देणगी मोहीम व शेअर लिंक') }}</h2>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('नवीन मोहीम') }}</a>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ __('सर्वसाधारण देणगी लिंक') }}</h3>
        <p class="hint" style="margin-bottom:.75rem;">{{ __('कोणत्याही मोहिमेशिवाय देणगी घेण्यासाठी ही लिंक कुठेही शेअर करा.') }}</p>
        @include('admin.partials.share', ['url' => route('donate.show'), 'text' => __('मानव सेवा केंद्राच्या कार्यास देणगी देऊन सहभागी व्हा 🙏')])
    </div>

    <div class="card">
        <table>
            <thead><tr><th>{{ __('मोहीम') }}</th><th>{{ __('उद्दिष्ट') }}</th><th>{{ __('जमा') }}</th><th style="width:22%">{{ __('प्रगती') }}</th><th>{{ __('देणगीदार') }}</th><th>{{ __('स्थिती') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($campaigns as $c)
                    @php($pct = $c->goal_amount > 0 ? min(100, round(($c->raised ?? 0) / $c->goal_amount * 100)) : null)
                    <tr>
                        <td><strong>{{ $c->title }}</strong><div class="muted">/donate/{{ $c->slug }}</div></td>
                        <td>{{ $c->goal_amount ? '₹'.number_format($c->goal_amount) : '—' }}</td>
                        <td class="amount-in">₹{{ number_format($c->raised ?? 0) }}</td>
                        <td>@if ($pct !== null)<div class="progress"><span style="width:{{ $pct }}%"></span></div><span class="muted">{{ $pct }}%</span>@endif</td>
                        <td>{{ $c->donors }}</td>
                        <td><span class="badge badge-{{ $c->isOpen() ? 'active' : 'closed' }}">{{ $c->isOpen() ? __('सुरू') : __('बंद') }}</span></td>
                        <td><a href="{{ route('admin.campaigns.show', $c) }}" class="btn btn-secondary btn-sm"><x-icon name="share" />{{ __('शेअर / तपशील') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">{{ __('अद्याप मोहीम नाही. उदा. "शालेय साहित्य वाटप २०२७" अशी मोहीम तयार करून लिंक शेअर करा.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
