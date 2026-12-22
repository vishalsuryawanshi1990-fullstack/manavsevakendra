@extends('admin.layout')

@section('title', __('हिशेब नोंद'))

@section('content')
    @php($type = old('type', $transaction->type))
    <div class="admin-topbar">
        <h2>{{ $transaction->exists ? __('हिशेब नोंद संपादन') : ($type === 'income' ? __('नवीन जमा नोंद') : __('नवीन खर्च नोंद')) }}</h2>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" action="{{ $transaction->exists ? route('admin.transactions.update', $transaction) : route('admin.transactions.store') }}">
        @csrf
        @if ($transaction->exists) @method('PUT') @endif
        <div class="card">
            <div class="form-grid">
                <div class="field"><label>{{ __('प्रकार *') }}</label>
                    <select name="type" id="type">
                        <option value="expense" @selected($type === 'expense')>{{ __('खर्च') }}</option>
                        <option value="income" @selected($type === 'income')>{{ __('जमा') }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ __('वर्ग *') }}</label>
                    <input type="text" name="category" list="cats" value="{{ old('category', $transaction->category) }}" required />
                    <datalist id="cats">
                        @foreach (array_merge(\App\Models\Transaction::EXPENSE_CATEGORIES, \App\Models\Transaction::INCOME_CATEGORIES) as $c)<option value="{{ $c }}">{{ __($c) }}</option>@endforeach
                    </datalist>
                </div>
                <div class="field"><label>{{ __('रक्कम (₹) *') }}</label><input type="number" min="0.01" step="0.01" name="amount" value="{{ old('amount', $transaction->amount) }}" required /></div>
                <div class="field"><label>{{ __('दिनांक *') }}</label><input type="date" name="transaction_date" value="{{ old('transaction_date', optional($transaction->transaction_date)->format('Y-m-d')) }}" required /></div>
                <div class="field"><label>{{ __('पद्धत *') }}</label>
                    <select name="mode">
                        @foreach (['cash', 'bank', 'upi', 'cheque'] as $m)
                            <option value="{{ $m }}" @selected(old('mode', $transaction->mode) === $m)>{{ __(\App\Models\Transaction::MODES[$m]) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('संदर्भ (बिल / व्हाउचर / धनादेश क्र.)') }}</label><input type="text" name="reference" value="{{ old('reference', $transaction->reference) }}" /></div>
                <div class="field"><label>{{ __('व्यक्ती / संस्था') }}</label><input type="text" name="party_name" value="{{ old('party_name', $transaction->party_name) }}" /></div>
                <div class="field"><label>{{ __('संबंधित सामाजिक उपक्रम') }}</label>
                    <select name="activity_id">
                        <option value="">—</option>
                        @foreach ($activities as $a)
                            <option value="{{ $a->id }}" @selected((string) old('activity_id', $transaction->activity_id) === (string) $a->id)>{{ $a->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field span-2"><label>{{ __('तपशील') }}</label><textarea name="description" rows="2">{{ old('description', $transaction->description) }}</textarea></div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('जतन करा') }}</button>
    </form>

    @if ($transaction->exists)
        <form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" style="margin-top:1rem;" onsubmit="return confirm('{{ __('ही नोंद हटवायची?') }}');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('हटवा') }}</button>
        </form>
    @endif
@endsection
