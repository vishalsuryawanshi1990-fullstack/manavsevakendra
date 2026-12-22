@extends('admin.layout')

@section('title', __('जमा-खर्च'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('जमा-खर्च हिशेब') }}</h2>
        <div class="actions">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-secondary btn-sm"><x-icon name="download" />CSV / Excel</a>
            <a href="{{ route('admin.transactions.create', ['type' => 'income']) }}" class="btn btn-secondary btn-sm"><x-icon name="plus" />{{ __('जमा') }}</a>
            <a href="{{ route('admin.transactions.create', ['type' => 'expense']) }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('खर्च') }}</a>
        </div>
    </div>

    <form method="GET" class="filters card">
        <label class="muted" style="margin:0; align-self:center;">{{ __('पासून') }}</label><input type="date" name="from" value="{{ $filters['from'] }}" />
        <label class="muted" style="margin:0; align-self:center;">{{ __('पर्यंत') }}</label><input type="date" name="to" value="{{ $filters['to'] }}" />
        <select name="type">
            <option value="">{{ __('जमा व खर्च') }}</option>
            <option value="income" @selected(($filters['type'] ?? '') === 'income')>{{ __('फक्त जमा') }}</option>
            <option value="expense" @selected(($filters['type'] ?? '') === 'expense')>{{ __('फक्त खर्च') }}</option>
        </select>
        <select name="mode">
            <option value="">{{ __('सर्व पद्धती') }}</option>
            @foreach (\App\Models\Transaction::MODES as $k => $v)
                <option value="{{ $k }}" @selected(($filters['mode'] ?? '') === $k)>{{ __($v) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><x-icon name="filter" />{{ __('दाखवा') }}</button>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm"><x-icon name="reset" />{{ __('चालू आर्थिक वर्ष') }}</a>
    </form>

    <div class="stat-grid">
        <div class="stat-card green"><x-icon name="trending-up" class="stat-icon" /><div class="value">₹{{ number_format($income) }}</div><div class="label">{{ __('एकूण जमा') }}</div></div>
        <div class="stat-card maroon"><x-icon name="trending-down" class="stat-icon" /><div class="value">₹{{ number_format($expense) }}</div><div class="label">{{ __('एकूण खर्च') }}</div></div>
        <div class="stat-card"><x-icon name="wallet" class="stat-icon" /><div class="value">₹{{ number_format($income - $expense) }}</div><div class="label">{{ __('शिल्लक (या कालावधीत)') }}</div></div>
    </div>

    <div class="two-col">
        <div class="card">
            <table>
                <thead><tr><th>{{ __('दिनांक') }}</th><th>{{ __('वर्ग') }}</th><th>{{ __('तपशील') }}</th><th>{{ __('पद्धत') }}</th><th class="text-right">{{ __('रक्कम') }}</th><th></th></tr></thead>
                <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td>{{ $t->transaction_date->format('d-M-Y') }}</td>
                            <td><span class="badge badge-{{ $t->type }}">{{ __($t->category) }}</span></td>
                            <td>{{ $t->party_name }} @if ($t->description)<div class="muted">{{ \Illuminate\Support\Str::limit($t->description, 60) }}</div>@endif
                                @if ($t->activity)<div class="muted">{{ __('उपक्रम:') }} {{ $t->activity->title }}</div>@endif</td>
                            <td>{{ __(\App\Models\Transaction::MODES[$t->mode] ?? $t->mode) }}<div class="muted">{{ $t->reference }}</div></td>
                            <td class="text-right {{ $t->type === 'income' ? 'amount-in' : 'amount-out' }}">{{ $t->type === 'income' ? '+' : '−' }}₹{{ number_format($t->amount, 2) }}</td>
                            <td>@if ($t->source_type)<span class="muted" title="{{ __('ऑनलाइन पेमेंटमधून आपोआप') }}">auto</span>@else<a href="{{ route('admin.transactions.edit', $t) }}" class="btn btn-secondary btn-sm"><x-icon name="pencil" />{{ __('संपादन') }}</a>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">{{ __('या कालावधीत नोंद नाही.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $transactions->links() }}</div>
        </div>
        <div class="card">
            <h3 style="margin-top:0;">{{ __('वर्गनिहाय सारांश') }}</h3>
            <table>
                @foreach ($byCategory as $row)
                    <tr><td><span class="badge badge-{{ $row->type }}">{{ $row->type === 'income' ? __('जमा') : __('खर्च') }}</span> {{ __($row->category) }}</td><td class="text-right">₹{{ number_format($row->total) }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection
