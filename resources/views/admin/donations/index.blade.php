@extends('admin.layout')

@section('title', 'देणग्या')

@section('content')
    <div class="admin-topbar">
        <h2>देणग्या व पावत्या <span class="muted">(यशस्वी: ₹{{ number_format($paidTotal) }})</span></h2>
        <div class="actions">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-secondary btn-sm">CSV / Excel</a>
            <a href="{{ route('admin.donations.create') }}" class="btn btn-primary btn-sm">+ ऑफलाइन देणगी नोंद</a>
        </div>
    </div>

    <form method="GET" class="filters card">
        <input type="text" name="q" placeholder="नाव / मोबाईल / पावती क्र." value="{{ $filters['q'] ?? '' }}" />
        <select name="campaign">
            <option value="">सर्व मोहीम</option>
            @foreach ($campaigns as $c)
                <option value="{{ $c->id }}" @selected(($filters['campaign'] ?? '') == $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
        <select name="payment_status">
            <option value="">सर्व स्थिती</option>
            @foreach (['paid', 'pending', 'failed'] as $s)
                <option value="{{ $s }}" @selected(($filters['payment_status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="mode">
            <option value="">सर्व पद्धती</option>
            @foreach (\App\Models\Donation::MODES as $k => $v)
                <option value="{{ $k }}" @selected(($filters['mode'] ?? '') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">फिल्टर करा</button>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm">रीसेट</a>
    </form>

    <div class="card">
        <table>
            <thead><tr><th>पावती</th><th>दिनांक</th><th>देणगीदार</th><th>मोबाईल</th><th>मोहीम</th><th>रक्कम</th><th>पद्धत</th><th>स्थिती</th><th></th></tr></thead>
            <tbody>
                @forelse ($donations as $d)
                    <tr>
                        <td>{{ $d->receipt_number ?: '—' }}</td>
                        <td>{{ ($d->paid_at ?? $d->created_at)->format('d-M-Y') }}</td>
                        <td>{{ $d->donor_name }}</td>
                        <td>{{ $d->mobile }}</td>
                        <td>{{ $d->campaign?->title ?? 'सर्वसाधारण' }}</td>
                        <td>₹{{ number_format($d->amount) }}</td>
                        <td>{{ \App\Models\Donation::MODES[$d->mode] ?? $d->mode }}</td>
                        <td><span class="badge badge-{{ $d->payment_status }}">{{ $d->payment_status }}</span></td>
                        <td class="actions">
                            @if ($d->payment_status === 'paid')<a class="btn btn-secondary btn-sm" href="{{ route('admin.donations.receipt', $d) }}">पावती</a>@endif
                            @unless ($d->payment_status === 'paid' && $d->mode === 'online')
                                <form method="POST" action="{{ route('admin.donations.destroy', $d) }}" class="inline" onsubmit="return confirm('ही नोंद हटवायची?');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">हटवा</button></form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9">देणगी नोंद नाही.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $donations->links() }}</div>
    </div>
@endsection
