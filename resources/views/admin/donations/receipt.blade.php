@extends('admin.layout')

@section('title', __('पावती ').$donation->receipt_number)

@section('content')
    <div class="admin-topbar no-print">
        <h2>{{ __('देणगी पावती') }}</h2>
        <div class="actions">
            <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('देणग्या') }}</a>
            <button onclick="window.print()" class="btn btn-primary btn-sm"><x-icon name="printer" />{{ __('प्रिंट / PDF') }}</button>
        </div>
    </div>

    <div class="card" style="max-width:720px; border:2px solid var(--navy-900);">
        <div class="receipt-head">
            <img src="{{ asset('images/logo.jpeg') }}" alt="{{ __('मानव सेवा केंद्र') }}" class="receipt-logo">
            <div class="receipt-org">
            <h2 style="margin:0; color:var(--maroon-600);">{{ __('मानव सेवा केंद्र') }}</h2>
            <div class="muted">{{ filled($org['address'] ?? null) ? $org['address'] : \App\Models\Setting::DEFAULT_ADDRESS }}</div>
            <div class="muted">
                @if (! empty($org['reg_trust_number'])) {{ __('सार्व. विश्वस्त नों. क्र.') }} {{ $org['reg_trust_number'] }} @endif
                @if (! empty($org['reg_society_number'])) {{ __('· संस्था नों. क्र.') }} {{ $org['reg_society_number'] }} @endif
            </div>
            @if (! empty($org['pan_80g']))<div class="muted">{{ $org['pan_80g'] }}</div>@endif
            <h3 style="margin:.75rem 0 0; letter-spacing:.1em;">{{ __('देणगी पावती') }}</h3>
            </div>
        </div>
        <div class="detail-grid">
            <div class="item"><div class="k">{{ __('पावती क्रमांक') }}</div><div class="v">{{ $donation->receipt_number }}</div></div>
            <div class="item"><div class="k">{{ __('दिनांक') }}</div><div class="v">{{ ($donation->paid_at ?? $donation->created_at)->format('d-m-Y') }}</div></div>
            <div class="item"><div class="k">{{ __('देणगीदार') }}</div><div class="v">{{ $donation->donor_name }}</div></div>
            <div class="item"><div class="k">{{ __('मोबाईल') }}</div><div class="v">{{ $donation->mobile ?: '—' }}</div></div>
            <div class="item"><div class="k">PAN</div><div class="v">{{ $donation->pan_number ?: '—' }}</div></div>
            <div class="item"><div class="k">{{ __('पद्धत') }}</div><div class="v">{{ __(\App\Models\Donation::MODES[$donation->mode] ?? $donation->mode) }} {{ $donation->razorpay_payment_id ? '('.$donation->razorpay_payment_id.')' : '' }}</div></div>
            <div class="item"><div class="k">{{ __('उद्देश') }}</div><div class="v">{{ $donation->campaign?->title ?? __('सर्वसाधारण देणगी') }}</div></div>
            @if ($donation->address)<div class="item"><div class="k">{{ __('पत्ता') }}</div><div class="v">{{ $donation->address }}</div></div>@endif
        </div>
        <div style="margin-top:1.5rem; padding:1rem; background:var(--gold-50); border-radius:.6rem; font-size:1.2rem; font-weight:800;">
            {{ __('रक्कम: ₹') }}{{ number_format($donation->amount, 2) }}
        </div>
        <p style="margin-top:1.25rem;">{{ __('आपल्या उदार देणगीबद्दल मानव सेवा केंद्र आपले मनःपूर्वक आभारी आहे.') }}</p>
        <div style="display:flex; justify-content:flex-end; margin-top:3rem;">
            <div style="text-align:center; border-top:1px solid #94a3b8; padding-top:.35rem; min-width:200px;">{{ __('अधिकृत स्वाक्षरी') }}</div>
        </div>
    </div>
@endsection
