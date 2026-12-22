<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    public const TYPES = [
        'life' => 'आजीव सदस्य',
        'annual' => 'वार्षिक सदस्य',
        'honorary' => 'मानद सदस्य',
        'volunteer' => 'स्वयंसेवक',
    ];

    protected $fillable = [
        'member_number', 'membership_application_id', 'full_name', 'mobile', 'whatsapp', 'email',
        'address', 'taluka', 'district', 'blood_group', 'occupation', 'membership_type', 'joined_on',
        'valid_until', 'status', 'notify_email', 'notify_whatsapp', 'photo_path', 'notes',
    ];

    protected $casts = [
        'joined_on' => 'date',
        'valid_until' => 'date',
        'notify_email' => 'boolean',
        'notify_whatsapp' => 'boolean',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->membership_type] ?? $this->membership_type);
    }

    /** The number to use for WhatsApp click-to-chat, digits only with the India country code. */
    public function whatsappNumber(): ?string
    {
        $raw = preg_replace('/\D+/', '', (string) ($this->whatsapp ?: $this->mobile));

        if ($raw === '') {
            return null;
        }

        return strlen($raw) === 10 ? '91'.$raw : $raw;
    }

    public static function nextNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "MSK-M-{$year}-";
        $last = static::query()->where('member_number', 'like', $prefix.'%')->orderByDesc('member_number')->value('member_number');
        $seq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
