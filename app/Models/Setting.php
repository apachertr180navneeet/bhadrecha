<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    public const DEVTOOLS_CACHE_KEY = 'setting_devtools_restriction_enabled';

    public static function isDevtoolsRestricted(): bool
    {
        try {
            return (bool) Cache::remember(self::DEVTOOLS_CACHE_KEY, 3600, function () {
                return static::where('key', 'devtools_restriction_enabled')->value('value') === '1';
            });
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function clearDevtoolsCache(): void
    {
        Cache::forget(self::DEVTOOLS_CACHE_KEY);
    }
}
