<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CookieConsent extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'consent_type',
        'analytics',
        'marketing',
        'functional',
        'consented_at'
    ];

    protected $casts = [
        'analytics' => 'boolean',
        'marketing' => 'boolean',
        'functional' => 'boolean',
        'consented_at' => 'datetime',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
}
