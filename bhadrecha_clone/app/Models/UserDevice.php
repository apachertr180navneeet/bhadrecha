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
        'device_id',
        'device_name',
        'device_type',
        'os',
        'browser',
        'browser_version',
        'ip_address',
        'latitude',
        'longitude',
        'city',
        'state',
        'country',
        'location_source',
        'user_agent',
        'logged_in_at',
        'last_active_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'logged_in_at' => 'datetime',
        'last_active_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLocationLabelAttribute(): string
    {
        $parts = array_filter([$this->city, $this->state, $this->country]);
        return !empty($parts) ? implode(', ', $parts) : 'Unknown';
    }

    public static function detectDeviceType(?string $userAgent): string
    {
        $ua = strtolower($userAgent ?? '');
        if ($ua === '') {
            return 'desktop';
        }

        if (
            str_contains($ua, 'ipad')
            || str_contains($ua, 'tablet')
            || str_contains($ua, 'playbook')
            || str_contains($ua, 'silk')
            || str_contains($ua, 'kindle')
            || (str_contains($ua, 'android') && !str_contains($ua, 'mobile'))
        ) {
            return 'tablet';
        }

        if (
            str_contains($ua, 'iphone')
            || str_contains($ua, 'ipod')
            || str_contains($ua, 'mobile')
            || str_contains($ua, 'windows phone')
            || str_contains($ua, 'blackberry')
            || str_contains($ua, 'opera mini')
        ) {
            return 'mobile';
        }

        return 'desktop';
    }

    public static function parseUserAgentDetails(?string $userAgent): array
    {
        $ua = $userAgent ?? '';
        $deviceType = static::detectDeviceType($ua);

        $browser = 'Browser';
        $browserVersion = '';
        if (preg_match('/Edg\/([\d.]+)/', $ua, $m)) {
            $browser = 'Edge';
            $browserVersion = $m[1];
        } elseif (preg_match('/(?:OPR|Opera)\/([\d.]+)/', $ua, $m)) {
            $browser = 'Opera';
            $browserVersion = $m[1];
        } elseif (preg_match('/Chrome\/([\d.]+)/', $ua, $m)) {
            $browser = 'Chrome';
            $browserVersion = $m[1];
        } elseif (preg_match('/Firefox\/([\d.]+)/', $ua, $m)) {
            $browser = 'Firefox';
            $browserVersion = $m[1];
        } elseif (preg_match('/Version\/([\d.]+).*Safari/', $ua, $m)) {
            $browser = 'Safari';
            $browserVersion = $m[1];
        }

        $os = 'Unknown OS';
        if (str_contains($ua, 'Windows NT 10.0')) {
            $os = 'Windows 10/11';
        } elseif (str_contains($ua, 'Windows')) {
            $os = 'Windows';
        } elseif (preg_match('/Android ([\d.]+)/', $ua, $m)) {
            $os = 'Android ' . $m[1];
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android';
        } elseif (preg_match('/(?:iPhone|iPad).*OS ([\d_]+)/', $ua, $m)) {
            $os = 'iOS ' . str_replace('_', '.', $m[1]);
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        $shortVer = $browserVersion !== '' ? ' ' . explode('.', $browserVersion)[0] : '';
        $deviceName = "{$browser}{$shortVer} on {$os}";

        return [
            'device_type' => $deviceType,
            'os' => $os,
            'browser' => $browser,
            'browser_version' => $browserVersion ?: null,
            'device_name' => $deviceName,
        ];
    }

    public static function parseDeviceName(?string $userAgent): string
    {
        return static::parseUserAgentDetails($userAgent)['device_name'];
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
