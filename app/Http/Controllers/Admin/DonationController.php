<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Member;
use App\Models\Setting;
use App\Models\Transaction;
use App\Services\ErpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $query = Donation::query()->with('campaign')->latest();

        foreach (['payment_status', 'mode'] as $f) {
            if ($request->filled($f)) {
                $query->where($f, $request->string($f));
            }
        }
        if ($request->filled('campaign')) {
            $query->where('donation_campaign_id', (int) $request->query('campaign'));
        }
        if ($request->filled('q')) {
            $search = (string) $request->string('q');
            $query->where(fn ($q) => $q->where('donor_name', 'like', "%{$search}%")
                ->orWhere('mobile', 'like', "%{$search}%")
                ->orWhere('receipt_number', 'like', "%{$search}%"));
        }

        if ($request->query('export') === 'csv') {
            return $this->csv('donations-'.now()->format('Y-m-d').'.csv',
                [__('पावती क्र.'), __('दिनांक'), __('देणगीदार'), __('मोबाईल'), __('ई-मेल'), 'PAN', __('रक्कम'), __('पद्धत'), __('स्थिती'), __('मोहीम'), 'Razorpay Payment ID'],
                $query->cursor()->map(fn (Donation $d) => [
                    $d->receipt_number, optional($d->paid_at ?? $d->created_at)->format('d-m-Y'), $d->donor_name, $d->mobile,
                    $d->email, $d->pan_number, $d->amount, $d->mode, $d->payment_status, $d->campaign?->title, $d->razorpay_payment_id,
                ])
            );
        }

        return view('admin.donations.index', [
            'donations' => $query->paginate(25)->withQueryString(),
            'campaigns' => DonationCampaign::query()->orderBy('title')->get(['id', 'title']),
            'filters' => $request->only(['q', 'payment_status', 'mode', 'campaign']),
            'paidTotal' => (clone $query)->reorder()->where('payment_status', 'paid')->sum('amount'),
        ]);
    }

    /** Offline donation entry (cash / cheque / bank / UPI received at the office). */
    public function create(Request $request): View
    {
        return view('admin.donations.form', [
            'donation' => new Donation(['mode' => 'cash', 'donation_campaign_id' => $request->query('campaign')]),
            'campaigns' => DonationCampaign::query()->orderBy('title')->get(['id', 'title']),
            'members' => Member::query()->orderBy('full_name')->get(['id', 'full_name', 'member_number']),
        ]);
    }

    public function store(Request $request, ErpService $erp): RedirectResponse
    {
        $data = $request->validate([
            'donation_campaign_id' => 'nullable|exists:donation_campaigns,id',
            'member_id' => 'nullable|exists:members,id',
            'donor_name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'pan_number' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:1',
            'mode' => ['required', Rule::in(['cash', 'cheque', 'bank', 'upi'])],
            'paid_at' => 'nullable|date',
            'message' => 'nullable|string|max:1000',
        ]);

        $data['payment_status'] = 'paid';
        $data['paid_at'] = $data['paid_at'] ?? now();
        $data['receipt_number'] = $erp->nextDonationReceipt();

        $donation = Donation::query()->create($data);
        $erp->recordIncome($donation);

        return redirect()->route('admin.donations.receipt', $donation)->with('status', __('देणगी नोंदवली — पावती :receipt.', ['receipt' => $donation->receipt_number]));
    }

    public function receipt(Donation $donation): View
    {
        abort_unless($donation->payment_status === 'paid', 404);

        return view('admin.donations.receipt', [
            'donation' => $donation->load('campaign'),
            'org' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        if ($donation->payment_status === 'paid' && $donation->mode === 'online') {
            return back()->withErrors(['donation' => __('ऑनलाइन यशस्वी देणगी हटवता येत नाही (Razorpay मध्ये नोंद आहे).')]);
        }

        Transaction::query()->where('source_type', $donation->getMorphClass())->where('source_id', $donation->id)->delete();
        $donation->delete();

        return redirect()->route('admin.donations.index')->with('status', __('देणगी नोंद व संबंधित हिशेब नोंद हटवली.'));
    }
}
