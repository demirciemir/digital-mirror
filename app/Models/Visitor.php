<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_hash',
        'user_agent',
        'device_type',
        'os',
        'browser',
        'screen_resolution',
        'language',
        'timezone',
        'referrer',
        'country',
        'city'
    ];

    public function cookieConsent()
    {
        return $this->hasOne(CookieConsent::class);
    }
}
