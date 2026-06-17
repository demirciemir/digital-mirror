<?php

namespace App\Services;

use App\Models\Visitor;
use App\Models\CookieConsent;
use Illuminate\Http\Request;

class VisitorService
{
    public function recordConsent(Request $request)
    {
        // For simulation, we gather data from the request payload
        $payload = $request->input('payload', []);
        
        $ip = $request->ip();
        
        // Simulating the data processing
        $visitor = Visitor::create([
            'ip_hash' => hash('sha256', $ip . config('app.key')), // Anonymized
            'user_agent' => $payload['user_agent'] ?? $request->userAgent(),
            'device_type' => $payload['device_type'] ?? 'desktop',
            'os' => $payload['os'] ?? 'Unknown',
            'browser' => $payload['browser'] ?? 'Unknown',
            'screen_resolution' => $payload['screen_resolution'] ?? null,
            'language' => $payload['language'] ?? 'tr',
            'timezone' => $payload['timezone'] ?? null,
            'referrer' => $payload['referrer'] ?? null,
            'country' => 'Simülasyon (Lokasyon Çekilmedi)', 
            'city' => 'Simülasyon',
        ]);

        $consentType = $request->input('consent_type', 'minimal'); // full, minimal

        CookieConsent::create([
            'visitor_id' => $visitor->id,
            'consent_type' => $consentType,
            'analytics' => in_array($consentType, ['full', 'analytics']),
            'marketing' => in_array($consentType, ['full', 'marketing']),
            'functional' => true, // functional is always true
        ]);

        return $visitor;
    }
}
