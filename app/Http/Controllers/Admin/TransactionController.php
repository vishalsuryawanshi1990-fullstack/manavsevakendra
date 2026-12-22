<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        // Default period: the current Indian financial year (1 April – 31 March).
        $fyStart = now()->month >= 4 ? now()->startOfYear()->month(4) : now()->subYear()->startOfYear()->month(4);
        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : $fyStart;
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : $fyStart->copy()->addYear()->subDay();

        $query = Transaction::query()
            ->whereBetween('transaction_date', [$from->toDateString(), $to->toDateString()])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('mode'), fn ($q) => $q->where('mode', $request->string('mode')))
            ->orderByDesc('transaction_date')->orderByDesc('id');

        if ($request->query('export') === 'csv') {
            return $this->csv('ledger-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv',
                [__('दिनांक'), __('प्रकार'), __('वर्ग'), __('रक्कम'), __('पद्धत'), __('संदर्भ'), __('व्यक्ती / संस्था'), __('तपशील')],
                $query->cursor()->map(fn (Transaction $t) => [
                    $t->transaction_date->format('d-m-Y'), $t->type === 'income' ? __('जमा') : __('खर्च'), $t->category, $t->amount,
                    $t->mode, $t->reference, $t->party_name, $t->description,
                ])
            );
        }

        $byCategory = (clone $query)->reorder()->toBase()
            ->selectRaw('type, category, sum(amount) as total')->groupBy('type', 'category')->orderByDesc('total')->get();

        $income = (float) $byCategory->where('type', 'income')->sum('total');
        $expense = (float) $byCategory->where('type', 'expense')->sum('total');

        return view('admin.transactions.index', [
            'transactions' => $query->with('activity')->paginate(30)->withQueryString(),
            'filters' => $request->only(['type', 'category', 'mode']) + ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'income' => $income,
            'expense' => $expense,
            'byCategory' => $byCategory,
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new Transaction([
            'type' => $request->query('type', 'expense'), 'transaction_date' => now(), 'mode' => 'cash',
            'activity_id' => $request->query('activity'),
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        Transaction::query()->create($this->validated($request) + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.transactions.index')->with('status', __('हिशेब नोंद जतन झाली.'));
    }

    public function edit(Transaction $transaction): View
    {
        abort_if($transaction->source_type !== null, 403, __('ऑनलाइन पेमेंटमधून आपोआप तयार झालेली नोंद बदलता येत नाही.'));

        return $this->form($transaction);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->source_type !== null, 403);
        $transaction->update($this->validated($request));

        return redirect()->route('admin.transactions.index')->with('status', __('हिशेब नोंद अद्ययावत झाली.'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->source_type !== null, 403);
        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('status', __('हिशेब नोंद हटवली.'));
    }

    private function form(Transaction $transaction): View
    {
        return view('admin.transactions.form', [
            'transaction' => $transaction,
            'activities' => Activity::query()->orderByDesc('activity_date')->get(['id', 'title']),
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'mode' => ['required', Rule::in(['cash', 'bank', 'upi', 'cheque'])],
            'reference' => 'nullable|string|max:255',
            'party_name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'activity_id' => 'nullable|exists:activities,id',
        ]);
    }
}
