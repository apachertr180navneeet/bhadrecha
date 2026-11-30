<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLoginHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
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
        'login_status',
        'blocked_reason',
        'logged_in_at',
        'logged_out_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'logged_in_at' => 'datetime',
        'logged_out_at' => 'datetime',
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
}
