<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** Shown on receipts until an address is saved in Settings. */
    public const DEFAULT_ADDRESS = 'I44, Elite Green Acres, Jambhul, Vadgao Mawal, Dist. Pune, Maharashtra, India - 412106';

    protected $fillable = ['key', 'value', 'label'];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
