@extends('admin.layout')

@section('title', 'हिशेब नोंद')

@section('content')
    @php($type = old('type', $transaction->type))
    <div class="admin-topbar">
        <h2>{{ $transaction->exists ? 'हिशेब नोंद संपादन' : ($type === 'income' ? 'नवीन जमा नोंद' : 'नवीन खर्च नोंद') }}</h2>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm">&larr; परत</a>
    </div>

    <form method="POST" action="{{ $transaction->exists ? route('admin.transactions.update', $transaction) : route('admin.transactions.store') }}">
        @csrf
        @if ($transaction->exists) @method('PUT') @endif
        <div class="card">
            <div class="form-grid">
                <div class="field"><label>प्रकार *</label>
                    <select name="type" id="type">
                        <option value="expense" @selected($type === 'expense')>खर्च</option>
                        <option value="income" @selected($type === 'income')>जमा</option>
                    </select>
                </div>
                <div class="field"><label>वर्ग *</label>
                    <input type="text" name="category" list="cats" value="{{ old('category', $transaction->category) }}" required />
                    <datalist id="cats">
                        @foreach (array_merge(\App\Models\Transaction::EXPENSE_CATEGORIES, \App\Models\Transaction::INCOME_CATEGORIES) as $c)<option value="{{ $c }}">@endforeach
                    </datalist>
                </div>
                <div class="field"><label>रक्कम (₹) *</label><input type="number" min="0.01" step="0.01" name="amount" value="{{ old('amount', $transaction->amount) }}" required /></div>
                <div class="field"><label>दिनांक *</label><input type="date" name="transaction_date" value="{{ old('transaction_date', optional($transaction->transaction_date)->format('Y-m-d')) }}" required /></div>
                <div class="field"><label>पद्धत *</label>
                    <select name="mode">
                        @foreach (['cash', 'bank', 'upi', 'cheque'] as $m)
                            <option value="{{ $m }}" @selected(old('mode', $transaction->mode) === $m)>{{ \App\Models\Transaction::MODES[$m] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>संदर्भ (बिल / व्हाउचर / धनादेश क्र.)</label><input type="text" name="reference" value="{{ old('reference', $transaction->reference) }}" /></div>
                <div class="field"><label>व्यक्ती / संस्था</label><input type="text" name="party_name" value="{{ old('party_name', $transaction->party_name) }}" /></div>
                <div class="field"><label>संबंधित सामाजिक उपक्रम</label>
                    <select name="activity_id">
                        <option value="">—</option>
                        @foreach ($activities as $a)
                            <option value="{{ $a->id }}" @selected((string) old('activity_id', $transaction->activity_id) === (string) $a->id)>{{ $a->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field span-2"><label>तपशील</label><textarea name="description" rows="2">{{ old('description', $transaction->description) }}</textarea></div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">जतन करा</button>
    </form>

    @if ($transaction->exists)
        <form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" style="margin-top:1rem;" onsubmit="return confirm('ही नोंद हटवायची?');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">हटवा</button>
        </form>
    @endif
@endsection
