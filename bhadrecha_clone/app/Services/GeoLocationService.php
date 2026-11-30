<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoLocationService
{
    public static function resolveLocation(?string $ip, $gpsLat = null, $gpsLng = null, ?string $permissionStatus = null): array
    {
        $result = [
            'latitude' => null,
            'longitude' => null,
            'city' => null,
            'state' => null,
            'country' => null,
            'location_source' => 'unavailable',
        ];

        // Only store GPS coordinates when the user explicitly granted permission
        if (
            $permissionStatus === 'granted'
            && is_numeric($gpsLat)
            && is_numeric($gpsLng)
            && (float) $gpsLat >= -90 && (float) $gpsLat <= 90
            && (float) $gpsLng >= -180 && (float) $gpsLng <= 180
        ) {
            $lat = round((float) $gpsLat, 7);
            $lng = round((float) $gpsLng, 7);

            $result['latitude'] = $lat;
            $result['longitude'] = $lng;
            $result['location_source'] = 'gps';

            $reverse = self::reverseGeocode($lat, $lng);
            $result['city'] = $reverse['city'] ?? null;
            $result['state'] = $reverse['state'] ?? null;
            $result['country'] = $reverse['country'] ?? null;

            return $result;
        }

        // Fallback to IP-based location only for valid public IPs
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $ipData = self::lookupIp($ip);
            if (!empty($ipData)) {
                $result['latitude'] = $ipData['latitude'] ?? null;
                $result['longitude'] = $ipData['longitude'] ?? null;
                $result['city'] = $ipData['city'] ?? null;
                $result['state'] = $ipData['state'] ?? null;
                $result['country'] = $ipData['country'] ?? null;
                $result['location_source'] = 'ip';
            }
        }

        return $result;
    }

    public static function distanceInMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public static function formatDistance(float $meters): string
    {
        if ($meters >= 1000) {
            return round($meters / 1000, 2) . ' km';
        }

        return round($meters) . ' m';
    }

    private static function reverseGeocode(float $lat, float $lng): array
    {
        $cacheKey = 'geo_rev_' . round($lat, 3) . '_' . round($lng, 3);

        return Cache::remember($cacheKey, now()->addHours(12), function () use ($lat, $lng) {
            try {
                $response = Http::timeout(2)
                    ->withHeaders(['User-Agent' => config('app.name', 'BhadrechaERP') . '/1.0'])
                    ->get('https://nominatim.openstreetmap.org/reverse', [
                        'format' => 'jsonv2',
                        'lat' => $lat,
                        'lon' => $lng,
                    ]);

                if ($response->successful()) {
                    $addr = $response->json('address', []);
                    return [
                        'city' => $addr['city'] ?? $addr['town'] ?? $addr['village'] ?? $addr['county'] ?? null,
                        'state' => $addr['state'] ?? null,
                        'country' => $addr['country'] ?? null,
                    ];
                }
            } catch (\Throwable $e) {
                // Fail silently so login is never blocked by external geocoding
            }

            return [];
        });
    }

    private static function lookupIp(string $ip): array
    {
        $cacheKey = 'geo_ip_' . md5($ip);

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($ip) {
            try {
                $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country,regionName,city,lat,lon',
                ]);

                if ($response->successful() && $response->json('status') === 'success') {
                    return [
                        'latitude' => $response->json('lat'),
                        'longitude' => $response->json('lon'),
                        'city' => $response->json('city'),
                        'state' => $response->json('regionName'),
                        'country' => $response->json('country'),
                    ];
                }
            } catch (\Throwable $e) {
                // Fail silently on timeout/network failure
            }

            return [];
        });
    }
}
