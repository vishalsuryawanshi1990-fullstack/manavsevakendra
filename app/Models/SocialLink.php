<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    public const PLATFORMS = [
        'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp',
        'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'telegram' => 'Telegram', 'website' => 'Website', 'other' => 'इतर',
    ];

    protected $fillable = ['platform', 'label', 'url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
