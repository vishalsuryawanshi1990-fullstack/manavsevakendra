<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Transaction extends Model
{
    public const INCOME_CATEGORIES = ['आजीव सदस्यत्व शुल्क', 'देणगी', 'अनुदान', 'व्याज', 'इतर उत्पन्न'];

    public const EXPENSE_CATEGORIES = ['सामाजिक उपक्रम', 'बांधकाम', 'पगार / मानधन', 'कार्यालयीन खर्च', 'वीज / पाणी', 'प्रवास', 'छपाई / प्रसिद्धी', 'बँक शुल्क', 'इतर खर्च'];

    public const MODES = ['cash' => 'रोख', 'bank' => 'बँक', 'upi' => 'UPI', 'cheque' => 'धनादेश', 'online' => 'ऑनलाइन (Razorpay)'];

    protected $fillable = [
        'type', 'category', 'amount', 'transaction_date', 'mode', 'reference', 'party_name', 'description',
        'source_type', 'source_id', 'activity_id', 'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
