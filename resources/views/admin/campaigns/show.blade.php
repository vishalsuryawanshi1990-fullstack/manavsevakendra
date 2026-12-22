@extends('admin.layout')

@section('title', $campaign->title)

@section('content')
    <div class="admin-topbar">
        <h2>{{ $campaign->title }}</h2>
        <div class="actions">
            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('सर्व मोहीम') }}</a>
            <a href="{{ route('admin.donations.create', ['campaign' => $campaign->id]) }}" class="btn btn-secondary btn-sm"><x-icon name="plus" />{{ __('ऑफलाइन देणगी') }}</a>
            <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-primary btn-sm"><x-icon name="pencil" />{{ __('संपादन') }}</a>
        </div>
    </div>

    @php($pct = $campaign->goal_amount > 0 ? min(100, round($raised / $campaign->goal_amount * 100)) : null)

    <div class="two-col">
        <div class="card">
            <h3 style="margin-top:0;">{{ __('देणगी लिंक शेअर करा') }}</h3>
            @include('admin.partials.share', ['url' => $campaign->publicUrl(), 'text' => $campaign->title.__(' — मानव सेवा केंद्राच्या या उपक्रमास देणगी देऊन सहभागी व्हा 🙏')])
            <p class="hint" style="margin-top:1rem;">
                <a href="{{ $campaign->publicUrl() }}" target="_blank" rel="noopener">{{ __('देणगी पेज उघडा') }} &rarr;</a>
                @unless ($campaign->isOpen()) · <strong>{{ __('ही मोहीम सध्या बंद आहे — लिंकवर देणगी स्वीकारली जाणार नाही.') }}</strong>@endunless
            </p>
        </div>
        <div class="card" style="text-align:center;">
            <div id="qr" class="qr" style="margin:0 auto;"></div>
            <p class="hint">{{ __('पोस्टर / बॅनरसाठी QR कोड — उजवे-क्लिक करून सेव्ह करा') }}</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card green"><x-icon name="rupee" class="stat-icon" /><div class="value">₹{{ number_format($raised) }}</div><div class="label">{{ __('जमा') }}</div></div>
        <div class="stat-card"><x-icon name="check" class="stat-icon" /><div class="value">{{ $campaign->goal_amount ? '₹'.number_format($campaign->goal_amount) : '—' }}</div><div class="label">{{ __('उद्दिष्ट') }}</div></div>
        <div class="stat-card light"><x-icon name="trending-up" class="stat-icon" /><div class="value">{{ $pct !== null ? $pct.'%' : '—' }}</div><div class="label">{{ __('प्रगती') }}</div></div>
        <div class="stat-card light"><x-icon name="clock" class="stat-icon" /><div class="value">{{ optional($campaign->ends_on)->format('d-M-Y') ?: '—' }}</div><div class="label">{{ __('शेवटची तारीख') }}</div></div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ __('या मोहिमेतील देणग्या') }}</h3>
        <table>
            <thead><tr><th>{{ __('दिनांक') }}</th><th>{{ __('देणगीदार') }}</th><th>{{ __('मोबाईल') }}</th><th>{{ __('रक्कम') }}</th><th>{{ __('पद्धत') }}</th><th>{{ __('स्थिती') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($donations as $d)
                    <tr>
                        <td>{{ ($d->paid_at ?? $d->created_at)->format('d-M-Y') }}</td>
                        <td>{{ $d->donor_name }} @if ($d->is_anonymous)<span class="muted">{{ __('(अनामिक)') }}</span>@endif</td>
                        <td>{{ $d->mobile }}</td>
                        <td>₹{{ number_format($d->amount) }}</td>
                        <td>{{ __(\App\Models\Donation::MODES[$d->mode] ?? $d->mode) }}</td>
                        <td><span class="badge badge-{{ $d->payment_status }}">{{ $d->payment_status }}</span></td>
                        <td>@if ($d->payment_status === 'paid')<a class="btn btn-secondary btn-sm" href="{{ route('admin.donations.receipt', $d) }}"><x-icon name="receipt" />{{ __('पावती') }}</a>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="7">{{ __('अद्याप देणगी नाही.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $donations->links() }}</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
    <script>
        (function () {
            if (typeof qrcode !== 'function') return;
            var qr = qrcode(0, 'M');
            qr.addData(@json($campaign->publicUrl()));
            qr.make();
            document.getElementById('qr').innerHTML = qr.createImgTag(5, 8);
            var img = document.querySelector('#qr img'); if (img) { img.style.width = '100%'; img.style.height = '100%'; }
        })();
    </script>
@endsection
