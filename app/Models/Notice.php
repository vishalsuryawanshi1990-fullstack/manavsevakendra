<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    public const AUDIENCES = [
        'active_members' => 'सर्व सक्रिय सदस्य',
        'all_members' => 'सर्व सदस्य (निष्क्रिय सह)',
        'body_members' => 'कार्यकारी मंडळ',
        'public_only' => 'फक्त वेबसाईट सूचना फलक',
    ];

    protected $fillable = [
        'title', 'body', 'link', 'audience', 'show_on_website', 'send_email', 'sent_at',
        'email_sent_count', 'email_failed_count', 'created_by',
    ];

    protected $casts = [
        'show_on_website' => 'boolean',
        'send_email' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
