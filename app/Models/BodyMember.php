<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyMember extends Model
{
    public const BODY_TYPES = [
        'executive' => 'कार्यकारी मंडळ',
        'trustee' => 'विश्वस्त मंडळ',
        'advisory' => 'सल्लागार मंडळ',
    ];

    public const DESIGNATIONS = ['अध्यक्ष', 'उपाध्यक्ष', 'सचिव', 'सहसचिव', 'खजिनदार', 'विश्वस्त', 'सदस्य', 'सल्लागार'];

    protected $fillable = [
        'member_id', 'name', 'designation', 'body_type', 'mobile', 'email', 'photo_path', 'bio',
        'term_start', 'term_end', 'sort_order', 'is_active', 'show_on_website',
    ];

    protected $casts = [
        'term_start' => 'date',
        'term_end' => 'date',
        'is_active' => 'boolean',
        'show_on_website' => 'boolean',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
