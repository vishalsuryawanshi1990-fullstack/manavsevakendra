<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Services\ErpService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * The shareable "request for donation" link: /donate/{campaign-slug} (or /donate for a general gift).
 * The same store/verify endpoints back both this page and the Next.js site (via /api/donations).
 */
class DonateController extends Controller
{
    public function show(?string $slug = null): View
    {
        // The public page is Marathi; it shares the admin share-buttons partial, which is translatable.
        app()->setLocale('mr');

        $campaign = $slug ? DonationCampaign::query()->where('slug', $slug)->firstOrFail() : null;

        return view('donate', [
            'campaign' => $campaign,
            'raised' => $campaign?->raised() ?? 0,
            'amounts' => $campaign?->suggestedAmounts()
                ?? array_values(array_filter(array_map('intval', explode(',', Setting::get('donation_suggested_amounts', '500,1000,2100,5000'))))),
            'razorpayEnabled' => app(RazorpayService::class)->isConfigured(),
            'socialLinks' => SocialLink::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'org' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function store(Request $request, RazorpayService $razorpay, ErpService $erp): JsonResponse
    {
        $data = $request->validate([
            'campaign' => 'nullable|string|exists:donation_campaigns,slug',
            'donor_name' => 'required|string|max:255',
            'mobile' => 'required|string|min:10|max:20',
            'email' => 'nullable|email|max:255',
            'pan_number' => ['nullable', 'string', 'regex:/^[A-Za-z]{5}[0-9]{4}[A-Za-z]$/'],
            'address' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:1|max:1000000',
            'is_anonymous' => 'nullable|boolean',
            'message' => 'nullable|string|max:500',
        ], ['pan_number.regex' => 'PAN क्रमांक योग्य नाही (उदा. ABCDE1234F).']);

        $campaign = isset($data['campaign']) ? DonationCampaign::query()->where('slug', $data['campaign'])->first() : null;

        if ($campaign && ! $campaign->isOpen()) {
            return response()->json(['message' => 'ही देणगी मोहीम आता बंद झाली आहे.'], 422);
        }
        if ($campaign && $data['amount'] < (float) $campaign->min_amount) {
            return response()->json(['message' => 'किमान देणगी ₹'.number_format((float) $campaign->min_amount).' आहे.', 'errors' => ['amount' => ['किमान रक्कम पूर्ण नाही.']]], 422);
        }

        $donation = Donation::query()->create([
            'donation_campaign_id' => $campaign?->id,
            'donor_name' => $data['donor_name'],
            'mobile' => $data['mobile'],
            'email' => $data['email'] ?? null,
            'pan_number' => isset($data['pan_number']) ? strtoupper($data['pan_number']) : null,
            'address' => $data['address'] ?? null,
            'amount' => round((float) $data['amount'], 2),
            'mode' => 'online',
            'payment_status' => 'pending',
            'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
            'message' => $data['message'] ?? null,
        ]);

        if (! $razorpay->isConfigured()) {
            $erp->alertOffice('ऑनलाइन देणगी इच्छा (पेमेंट गेटवे बंद)', "{$donation->donor_name} ({$donation->mobile}) — ₹{$donation->amount}. कृपया संपर्क करा.");

            return response()->json([
                'donation_id' => $donation->id,
                'razorpay' => null,
                'message' => 'आपली माहिती मिळाली. ऑनलाइन पेमेंट सध्या उपलब्ध नाही — कार्यालय लवकरच आपल्याशी संपर्क करेल.',
            ], 201);
        }

        $order = $razorpay->createOrder((float) $donation->amount, 'DON-'.$donation->id, [
            'donation_id' => $donation->id,
            'campaign' => $campaign?->slug ?? 'general',
        ]);
        $donation->forceFill(['razorpay_order_id' => $order['id']])->save();

        return response()->json([
            'donation_id' => $donation->id,
            'razorpay' => ['order_id' => $order['id'], 'key_id' => $razorpay->keyId(), 'amount' => (float) $donation->amount],
        ], 201);
    }

    public function verify(Request $request, RazorpayService $razorpay, ErpService $erp): JsonResponse
    {
        $data = $request->validate([
            'donation_id' => 'required|integer|exists:donations,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $donation = Donation::query()->findOrFail($data['donation_id']);

        if ($donation->razorpay_order_id !== $data['razorpay_order_id']) {
            return response()->json(['verified' => false, 'message' => 'ऑर्डर जुळत नाही.'], 422);
        }

        if ($donation->payment_status === 'paid') {
            return response()->json(['verified' => true, 'receipt_number' => $donation->receipt_number, 'message' => 'देणगी आधीच नोंदवली आहे. धन्यवाद!']);
        }

        if (! $razorpay->verifySignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            $donation->forceFill(['payment_status' => 'failed'])->save();

            return response()->json(['verified' => false, 'message' => 'पेमेंट सत्यापित करता आले नाही.'], 422);
        }

        DB::transaction(function () use ($donation, $data, $erp) {
            $donation->forceFill([
                'payment_status' => 'paid',
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature' => $data['razorpay_signature'],
                'paid_at' => now(),
                'receipt_number' => $erp->nextDonationReceipt(),
            ])->save();

            $erp->recordIncome($donation);
        });

        $amount = '₹'.number_format((float) $donation->amount, 2);

        $erp->mail($donation->email, 'देणगीबद्दल मनःपूर्वक धन्यवाद — पावती '.$donation->receipt_number, implode("\n\n", [
            "नमस्कार {$donation->donor_name},",
            "आपली {$amount} ची देणगी मिळाली आहे. आपल्या सहकार्याबद्दल मानव सेवा केंद्र आपले मनःपूर्वक आभारी आहे.",
            "पावती क्रमांक: {$donation->receipt_number}\nपेमेंट ID: {$donation->razorpay_payment_id}",
        ]));
        $erp->alertOffice("नवीन ऑनलाइन देणगी — {$amount}", "{$donation->donor_name} ({$donation->mobile})\nपावती: {$donation->receipt_number}".($donation->campaign ? "\nमोहीम: {$donation->campaign->title}" : ''));

        return response()->json([
            'verified' => true,
            'receipt_number' => $donation->receipt_number,
            'message' => 'देणगी यशस्वी! आपल्या सहकार्याबद्दल मनःपूर्वक धन्यवाद.',
        ]);
    }
}
