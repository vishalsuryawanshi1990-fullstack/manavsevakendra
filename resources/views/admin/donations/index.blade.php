@extends('admin.layout')

@section('title', __('देणग्या'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('देणग्या व पावत्या') }} <span class="muted">{{ __('(यशस्वी: ₹') }}{{ number_format($paidTotal) }})</span></h2>
        <div class="actions">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-secondary btn-sm"><x-icon name="download" />CSV / Excel</a>
            <a href="{{ route('admin.donations.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('ऑफलाइन देणगी नोंद') }}</a>
        </div>
    </div>

    <form method="GET" class="filters card">
        <input type="text" name="q" placeholder="{{ __('नाव / मोबाईल / पावती क्र.') }}" value="{{ $filters['q'] ?? '' }}" />
        <select name="campaign">
            <option value="">{{ __('सर्व मोहीम') }}</option>
            @foreach ($campaigns as $c)
                <option value="{{ $c->id }}" @selected(($filters['campaign'] ?? '') == $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
        <select name="payment_status">
            <option value="">{{ __('सर्व स्थिती') }}</option>
            @foreach (['paid', 'pending', 'failed'] as $s)
                <option value="{{ $s }}" @selected(($filters['payment_status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="mode">
            <option value="">{{ __('सर्व पद्धती') }}</option>
            @foreach (\App\Models\Donation::MODES as $k => $v)
                <option value="{{ $k }}" @selected(($filters['mode'] ?? '') === $k)>{{ __($v) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><x-icon name="filter" />{{ __('फिल्टर करा') }}</button>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm"><x-icon name="reset" />{{ __('रीसेट') }}</a>
    </form>

    <div class="card">
        <table>
            <thead><tr><th>{{ __('पावती') }}</th><th>{{ __('दिनांक') }}</th><th>{{ __('देणगीदार') }}</th><th>{{ __('मोबाईल') }}</th><th>{{ __('मोहीम') }}</th><th>{{ __('रक्कम') }}</th><th>{{ __('पद्धत') }}</th><th>{{ __('स्थिती') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($donations as $d)
                    <tr>
                        <td>{{ $d->receipt_number ?: '—' }}</td>
                        <td>{{ ($d->paid_at ?? $d->created_at)->format('d-M-Y') }}</td>
                        <td>{{ $d->donor_name }}</td>
                        <td>{{ $d->mobile }}</td>
                        <td>{{ $d->campaign?->title ?? __('सर्वसाधारण') }}</td>
                        <td>₹{{ number_format($d->amount) }}</td>
                        <td>{{ __(\App\Models\Donation::MODES[$d->mode] ?? $d->mode) }}</td>
                        <td><span class="badge badge-{{ $d->payment_status }}">{{ $d->payment_status }}</span></td>
                        <td class="actions">
                            @if ($d->payment_status === 'paid')<a class="btn btn-secondary btn-sm" href="{{ route('admin.donations.receipt', $d) }}"><x-icon name="receipt" />{{ __('पावती') }}</a>@endif
                            @unless ($d->payment_status === 'paid' && $d->mode === 'online')
                                <form method="POST" action="{{ route('admin.donations.destroy', $d) }}" class="inline" onsubmit="return confirm('{{ __('ही नोंद हटवायची?') }}');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('हटवा') }}</button></form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9">{{ __('देणगी नोंद नाही.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $donations->links() }}</div>
    </div>
@endsection
