@extends('admin.layout')

@section('title', $campaign->title)

@section('content')
    <div class="admin-topbar">
        <h2>{{ $campaign->title }}</h2>
        <div class="actions">
            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary btn-sm">&larr; सर्व मोहीम</a>
            <a href="{{ route('admin.donations.create', ['campaign' => $campaign->id]) }}" class="btn btn-secondary btn-sm">+ ऑफलाइन देणगी</a>
            <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-primary btn-sm">संपादन</a>
        </div>
    </div>

    @php($pct = $campaign->goal_amount > 0 ? min(100, round($raised / $campaign->goal_amount * 100)) : null)

    <div class="two-col">
        <div class="card">
            <h3 style="margin-top:0;">देणगी लिंक शेअर करा</h3>
            @include('admin.partials.share', ['url' => $campaign->publicUrl(), 'text' => $campaign->title.' — मानव सेवा केंद्राच्या या उपक्रमास देणगी देऊन सहभागी व्हा 🙏'])
            <p class="hint" style="margin-top:1rem;">
                <a href="{{ $campaign->publicUrl() }}" target="_blank" rel="noopener">देणगी पेज उघडा &rarr;</a>
                @unless ($campaign->isOpen()) · <strong>ही मोहीम सध्या बंद आहे — लिंकवर देणगी स्वीकारली जाणार नाही.</strong>@endunless
            </p>
        </div>
        <div class="card" style="text-align:center;">
            <div id="qr" class="qr" style="margin:0 auto;"></div>
            <p class="hint">पोस्टर / बॅनरसाठी QR कोड — उजवे-क्लिक करून सेव्ह करा</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card green"><div class="value">₹{{ number_format($raised) }}</div><div class="label">जमा</div></div>
        <div class="stat-card"><div class="value">{{ $campaign->goal_amount ? '₹'.number_format($campaign->goal_amount) : '—' }}</div><div class="label">उद्दिष्ट</div></div>
        <div class="stat-card light"><div class="value">{{ $pct !== null ? $pct.'%' : '—' }}</div><div class="label">प्रगती</div></div>
        <div class="stat-card light"><div class="value">{{ optional($campaign->ends_on)->format('d-M-Y') ?: '—' }}</div><div class="label">शेवटची तारीख</div></div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">या मोहिमेतील देणग्या</h3>
        <table>
            <thead><tr><th>दिनांक</th><th>देणगीदार</th><th>मोबाईल</th><th>रक्कम</th><th>पद्धत</th><th>स्थिती</th><th></th></tr></thead>
            <tbody>
                @forelse ($donations as $d)
                    <tr>
                        <td>{{ ($d->paid_at ?? $d->created_at)->format('d-M-Y') }}</td>
                        <td>{{ $d->donor_name }} @if ($d->is_anonymous)<span class="muted">(अनामिक)</span>@endif</td>
                        <td>{{ $d->mobile }}</td>
                        <td>₹{{ number_format($d->amount) }}</td>
                        <td>{{ \App\Models\Donation::MODES[$d->mode] ?? $d->mode }}</td>
                        <td><span class="badge badge-{{ $d->payment_status }}">{{ $d->payment_status }}</span></td>
                        <td>@if ($d->payment_status === 'paid')<a class="btn btn-secondary btn-sm" href="{{ route('admin.donations.receipt', $d) }}">पावती</a>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="7">अद्याप देणगी नाही.</td></tr>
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
