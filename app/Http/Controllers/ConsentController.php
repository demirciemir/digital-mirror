<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VisitorService;

class ConsentController extends Controller
{
    protected $visitorService;

    public function __construct(VisitorService $visitorService)
    {
        $this->visitorService = $visitorService;
    }

    public function store(Request $request)
    {
        $visitor = $this->visitorService->recordConsent($request);

        // Put visitor id in session so we can attach it to the authenticating user or show their profile
        $request->session()->put('digital_mirror_visitor_id', $visitor->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Verileriniz (simülasyon) başarıyla işlendi ve dijital profiliniz oluşturuldu.',
            'visitor_id' => $visitor->id
        ]);
    }
}
