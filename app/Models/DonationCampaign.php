<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationCampaign extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'goal_amount', 'suggested_amounts', 'min_amount', 'cover_path', 'ends_on', 'is_active',
    ];

    protected $casts = [
        'goal_amount' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'ends_on' => 'date',
        'is_active' => 'boolean',
    ];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function isOpen(): bool
    {
        return $this->is_active && (! $this->ends_on || $this->ends_on->endOfDay()->isFuture());
    }

    public function raised(): float
    {
        return (float) $this->donations()->where('payment_status', 'paid')->sum('amount');
    }

    /** @return list<int> */
    public function suggestedAmounts(): array
    {
        $raw = $this->suggested_amounts ?: Setting::get('donation_suggested_amounts', '500,1000,2100,5000');

        return array_values(array_filter(array_map('intval', explode(',', $raw))));
    }

    public function publicUrl(): string
    {
        return route('donate.show', $this->slug);
    }
}
