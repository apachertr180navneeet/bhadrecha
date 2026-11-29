<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'device_token',
        'device_name',
        'ip_address',
        'user_agent',
        'logged_in_at',
        'last_active_at',
    ];

    protected $casts = [
        'logged_in_at' => 'datetime',
        'last_active_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function parseDeviceName(?string $userAgent): string
    {
        $ua = $userAgent ?? '';
        $browser = 'Browser';
        if (str_contains($ua, 'Edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($ua, 'OPR/') || str_contains($ua, 'Opera')) {
            $browser = 'Opera';
        } elseif (str_contains($ua, 'Chrome/')) {
            $browser = 'Chrome';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Firefox';
        } elseif (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) {
            $browser = 'Safari';
        }

        $os = 'Unknown OS';
        if (str_contains($ua, 'Windows')) {
            $os = 'Windows';
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android';
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        return "{$browser} on {$os}";
    }

    public static function pruneExpired(?int $userId = null): void
    {
        $lifetimeMinutes = (int) config('session.lifetime', 120);
        $midnight = now()->startOfDay();

        $query = static::query();
        if (!is_null($userId)) {
            $query->where('user_id', $userId);
        }

        $query->where(function ($q) use ($lifetimeMinutes, $midnight) {
            $q->where('last_active_at', '<', now()->subMinutes($lifetimeMinutes))
                ->orWhere('logged_in_at', '<', $midnight)
                ->orWhereNull('logged_in_at');
        })->delete();
    }
}
