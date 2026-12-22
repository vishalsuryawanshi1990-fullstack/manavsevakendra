@extends('admin.layout')

@section('title', $member->full_name)

@section('content')
    <div class="admin-topbar">
        <h2>{{ $member->member_number }} — {{ $member->full_name }}</h2>
        <div class="actions">
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary btn-sm">&larr; यादी</a>
            <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-primary btn-sm">संपादन</a>
        </div>
    </div>

    <div class="card">
        <div class="detail-grid">
            @if ($member->photo_path)
                <div class="item"><img class="photo-preview" src="{{ asset('storage/'.$member->photo_path) }}" alt="फोटो" /></div>
            @endif
            <div class="item"><div class="k">प्रकार</div><div class="v">{{ $member->typeLabel() }}</div></div>
            <div class="item"><div class="k">स्थिती</div><div class="v"><span class="badge badge-{{ $member->status }}">{{ $member->status === 'active' ? 'सक्रिय' : 'निष्क्रिय' }}</span></div></div>
            <div class="item"><div class="k">सामील दिनांक</div><div class="v">{{ optional($member->joined_on)->format('d-M-Y') ?: '—' }}</div></div>
            <div class="item"><div class="k">वैधता</div><div class="v">{{ optional($member->valid_until)->format('d-M-Y') ?: 'आजीव' }}</div></div>
            <div class="item"><div class="k">मोबाईल</div><div class="v">{{ $member->mobile ?: '—' }}</div></div>
            <div class="item"><div class="k">व्हॉट्सअॅप</div><div class="v">
                @if ($n = $member->whatsappNumber())<a href="https://wa.me/{{ $n }}" target="_blank" rel="noopener">{{ $member->whatsapp ?: $member->mobile }}</a>@else — @endif
            </div></div>
            <div class="item"><div class="k">ई-मेल</div><div class="v">{{ $member->email ?: '—' }}</div></div>
            <div class="item"><div class="k">तालुका / जिल्हा</div><div class="v">{{ $member->taluka ?: '—' }}, {{ $member->district ?: '—' }}</div></div>
            <div class="item"><div class="k">रक्तगट</div><div class="v">{{ $member->blood_group ?: '—' }}</div></div>
            <div class="item"><div class="k">व्यवसाय</div><div class="v">{{ $member->occupation ?: '—' }}</div></div>
            <div class="item"><div class="k">पत्ता</div><div class="v">{{ $member->address ?: '—' }}</div></div>
            <div class="item"><div class="k">मूळ ऑनलाइन अर्ज</div><div class="v">
                @if ($member->application)<a href="{{ route('admin.registrations.show', $member->application) }}">{{ $member->application->application_number }}</a>@else — (थेट नोंद) @endif
            </div></div>
        </div>
        @if ($member->notes)<p class="hint" style="margin-top:1rem;">{{ $member->notes }}</p>@endif
    </div>

    <div class="card">
        <div class="admin-topbar" style="margin-bottom:.75rem;">
            <h3 style="margin:0;">देणग्या</h3>
        </div>
        <table>
            <thead><tr><th>पावती</th><th>दिनांक</th><th>रक्कम</th><th>पद्धत</th><th>स्थिती</th></tr></thead>
            <tbody>
                @forelse ($member->donations as $d)
                    <tr><td>{{ $d->receipt_number ?: '—' }}</td><td>{{ optional($d->paid_at ?? $d->created_at)->format('d-M-Y') }}</td><td>₹{{ number_format($d->amount, 0) }}</td><td>{{ \App\Models\Donation::MODES[$d->mode] ?? $d->mode }}</td><td><span class="badge badge-{{ $d->payment_status }}">{{ $d->payment_status }}</span></td></tr>
                @empty
                    <tr><td colspan="5">नोंद नाही.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('हा सदस्य कायमचा हटवायचा?');">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm">सदस्य हटवा</button>
    </form>
@endsection
