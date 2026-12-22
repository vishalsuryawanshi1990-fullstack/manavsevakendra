<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    public const CATEGORIES = ['शिक्षण', 'आरोग्य', 'पर्यावरण', 'अन्नदान', 'महिला सक्षमीकरण', 'ग्रामविकास', 'आपत्ती मदत', 'सांस्कृतिक', 'इतर'];

    public const STATUSES = ['planned' => 'नियोजित', 'ongoing' => 'चालू', 'completed' => 'पूर्ण'];

    protected $fillable = [
        'title', 'slug', 'category', 'summary', 'description', 'location', 'activity_date',
        'beneficiaries', 'volunteers', 'expense', 'cover_path', 'status', 'is_published',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'expense' => 'decimal:2',
        'is_published' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
