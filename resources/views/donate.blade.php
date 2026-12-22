@php
    $title = $campaign?->title ?? 'मानव सेवा केंद्रास देणगी द्या';
    $pct = $campaign && $campaign->goal_amount > 0 ? min(100, round($raised / $campaign->goal_amount * 100)) : null;
    $open = ! $campaign || $campaign->isOpen();
    $shareText = $title.' — मानव सेवा केंद्राच्या कार्यास देणगी देऊन सहभागी व्हा 🙏';
    $url = $campaign ? $campaign->publicUrl() : route('donate.show');
    $image = $campaign?->cover_path ? asset('storage/'.$campaign->cover_path) : null;
@endphp
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }} — मानव सेवा केंद्र</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($campaign?->description ?? ($org['mission_text'] ?? '')), 160) }}" />
    {{-- Link previews on WhatsApp / Facebook --}}
    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($campaign?->description ?? ($org['mission_text'] ?? '')), 200) }}" />
    <meta property="og:url" content="{{ $url }}" />
    <meta property="og:type" content="website" />
    @if ($image)<meta property="og:image" content="{{ $image }}" />@endif
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admin.css') }}?v={{ @filemtime(public_path('admin.css')) }}" />
    <style>
        body { background: var(--cream); }
        .wrap { max-width: 960px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }
        .brand { text-align: center; margin-bottom: 1.25rem; }
        .brand h1 { margin: 0; color: var(--maroon-600); font-size: 1.5rem; }
        .brand p { margin: .2rem 0 0; color: #64748b; font-size: .85rem; }
        .hero-img { width: 100%; max-height: 320px; object-fit: cover; border-radius: 1rem; margin-bottom: 1rem; }
        .amounts { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: .75rem; }
        .amounts button { border: 2px solid var(--gold-500); background: #fff; color: var(--navy-900); border-radius: 999px; padding: .45rem 1rem; font-weight: 700; cursor: pointer; font-family: inherit; }
        .amounts button.on { background: var(--gold-500); color: #fff; }
        .big { font-size: 1.05rem; padding: .8rem 1.5rem; width: 100%; justify-content: center; }
        .msg { padding: .9rem 1rem; border-radius: .6rem; margin-top: 1rem; font-weight: 600; display: none; }
        .msg.ok { display: block; background: var(--leaf-50); color: var(--leaf-600); border: 1px solid #b7e4c0; }
        .msg.err { display: block; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .desc { white-space: pre-line; line-height: 1.7; }
        .social a { margin-right: .5rem; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <h1>मानव सेवा केंद्र</h1>
        <p>"मानव सेवा हीच ईश्वर सेवा" · {{ $org['hero_location'] ?? 'मावळ, पुणे' }}</p>
    </div>

    <div class="two-col">
        <div>
            @if ($image)<img class="hero-img" src="{{ $image }}" alt="" />@endif
            <div class="card">
                <h2 style="margin-top:0; color:var(--navy-900);">{{ $title }}</h2>
                @if ($campaign && $campaign->goal_amount)
                    <div class="progress" style="margin:.5rem 0;"><span style="width:{{ $pct }}%"></span></div>
                    <p style="margin:.25rem 0 1rem;"><strong class="amount-in">₹{{ number_format($raised) }}</strong> जमा · उद्दिष्ट ₹{{ number_format($campaign->goal_amount) }} ({{ $pct }}%)
                        @if ($campaign->ends_on) · शेवटची तारीख {{ $campaign->ends_on->format('d-m-Y') }}@endif</p>
                @endif
                <div class="desc">{{ $campaign?->description ?? ($org['mission_text'] ?? '') }}</div>
            </div>
            <div class="card">
                <strong>ही लिंक मित्र-परिवारासोबत शेअर करा</strong>
                @include('admin.partials.share', ['url' => $url, 'text' => $shareText])
                @if ($socialLinks->isNotEmpty())
                    <p class="social" style="margin-top:1rem;">आम्हाला फॉलो करा:
                        @foreach ($socialLinks as $s)<a href="{{ $s->url }}" target="_blank" rel="noopener">{{ $s->label }}</a>@endforeach
                    </p>
                @endif
            </div>
        </div>

        <div class="card" style="align-self:start;">
            @if (! $open)
                <h3 style="margin-top:0;">ही मोहीम पूर्ण / बंद झाली आहे</h3>
                <p>आपल्या प्रतिसादाबद्दल धन्यवाद! <a href="{{ route('donate.show') }}">सर्वसाधारण देणगी द्या &rarr;</a></p>
            @else
                <h3 style="margin-top:0;">देणगी द्या</h3>
                <form id="donate-form">
                    <input type="hidden" name="campaign" value="{{ $campaign?->slug }}" />
                    <label>रक्कम (₹) *</label>
                    <div class="amounts">
                        @foreach ($amounts as $a)<button type="button" data-amt="{{ $a }}">₹{{ number_format($a) }}</button>@endforeach
                    </div>
                    <div class="field"><input type="number" name="amount" id="amount" min="{{ (int) ($campaign?->min_amount ?? 1) }}" step="1" placeholder="इतर रक्कम" required /></div>
                    <div class="field"><label>पूर्ण नाव *</label><input type="text" name="donor_name" required /></div>
                    <div class="field"><label>मोबाईल *</label><input type="tel" name="mobile" pattern="[0-9+ ]{10,15}" required /></div>
                    <div class="field"><label>ई-मेल (पावतीसाठी)</label><input type="email" name="email" /></div>
                    <div class="field"><label>PAN (80G करसवलतीसाठी, ऐच्छिक)</label><input type="text" name="pan_number" maxlength="10" style="text-transform:uppercase" /></div>
                    <div class="field"><label>पत्ता (ऐच्छिक)</label><textarea name="address" rows="2"></textarea></div>
                    <label class="check"><input type="checkbox" name="is_anonymous" value="1" /> माझे नाव सार्वजनिक यादीत दाखवू नका</label>
                    <button type="submit" class="btn btn-primary big" id="pay-btn">{{ $razorpayEnabled ? 'सुरक्षित ऑनलाइन देणगी द्या' : 'माहिती पाठवा' }}</button>
                    <p class="hint" style="text-align:center;">{{ $razorpayEnabled ? 'UPI / कार्ड / नेटबँकिंग — Razorpay द्वारे सुरक्षित पेमेंट' : 'ऑनलाइन पेमेंट सध्या बंद आहे — कार्यालय आपल्याशी संपर्क करेल.' }}</p>
                </form>
                <div id="msg" class="msg"></div>
            @endif
        </div>
    </div>

    <p class="hint" style="text-align:center; margin-top:2rem;">
        {{ $org['address'] ?? '' }}
        @if (! empty($org['reg_trust_number']))<br />सार्व. विश्वस्त नों. क्र. {{ $org['reg_trust_number'] }}@endif
        @if (! empty($org['org_phone'])) · {{ $org['org_phone'] }}@endif
    </p>
</div>

@if ($open)
    @if ($razorpayEnabled)<script src="https://checkout.razorpay.com/v1/checkout.js"></script>@endif
    <script>
    (function () {
        const form = document.getElementById('donate-form');
        const amount = document.getElementById('amount');
        const btn = document.getElementById('pay-btn');
        const msg = document.getElementById('msg');
        const csrf = document.querySelector('meta[name=csrf-token]').content;

        document.querySelectorAll('.amounts button').forEach(b => b.addEventListener('click', () => {
            document.querySelectorAll('.amounts button').forEach(x => x.classList.remove('on'));
            b.classList.add('on');
            amount.value = b.dataset.amt;
        }));
        amount.addEventListener('input', () => document.querySelectorAll('.amounts button').forEach(x => x.classList.remove('on')));

        function show(text, ok) { msg.textContent = text; msg.className = 'msg ' + (ok ? 'ok' : 'err'); }

        async function post(url, body) {
            const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(body) });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const first = data.errors ? Object.values(data.errors)[0][0] : null;
                throw new Error(first || data.message || 'काहीतरी चुकले. कृपया पुन्हा प्रयत्न करा.');
            }
            return data;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            btn.disabled = true; msg.className = 'msg';
            const payload = Object.fromEntries(new FormData(form).entries());
            payload.is_anonymous = !!payload.is_anonymous;
            if (!payload.campaign) delete payload.campaign;
            try {
                const created = await post(@json(route('donate.store')), payload);
                if (!created.razorpay) { show(created.message, true); form.reset(); return; }

                const rzp = new Razorpay({
                    key: created.razorpay.key_id,
                    order_id: created.razorpay.order_id,
                    amount: Math.round(created.razorpay.amount * 100),
                    currency: 'INR',
                    name: 'मानव सेवा केंद्र',
                    description: @json($title),
                    prefill: { name: payload.donor_name, email: payload.email || '', contact: payload.mobile },
                    theme: { color: '#7a1e1a' },
                    handler: async (resp) => {
                        try {
                            const v = await post(@json(route('donate.verify')), { donation_id: created.donation_id, ...resp });
                            show(v.message + ' पावती क्रमांक: ' + v.receipt_number, true);
                            form.style.display = 'none';
                        } catch (err) { show(err.message, false); }
                    },
                    modal: { ondismiss: () => { btn.disabled = false; show('पेमेंट रद्द झाले. आपण पुन्हा प्रयत्न करू शकता.', false); } },
                });
                rzp.open();
            } catch (err) {
                show(err.message, false);
            } finally {
                btn.disabled = false;
            }
        });
    })();
    </script>
@endif
</body>
</html>
