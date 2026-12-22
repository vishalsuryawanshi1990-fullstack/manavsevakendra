<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public const MODES = ['online' => 'ऑनलाइन', 'cash' => 'रोख', 'cheque' => 'धनादेश', 'bank' => 'बँक ट्रान्सफर', 'upi' => 'UPI'];

    protected $fillable = [
        'donation_campaign_id', 'member_id', 'receipt_number', 'donor_name', 'mobile', 'email', 'pan_number',
        'address', 'amount', 'mode', 'payment_status', 'razorpay_order_id', 'razorpay_payment_id',
        'razorpay_signature', 'is_anonymous', 'message', 'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DonationCampaign::class, 'donation_campaign_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
