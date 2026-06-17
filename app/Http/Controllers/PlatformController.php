<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Platform;
use App\Services\InferenceService;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    protected InferenceService $inferenceService;

    public function __construct(InferenceService $inferenceService)
    {
        $this->inferenceService = $inferenceService;
    }

    /**
     * Dijital Ayna ana sayfası - Platform listesini gösterir
     */
    public function index()
    {
        $platforms = Platform::with('company')->withCount('dataPoints')->get();
        return view('mirror.index', compact('platforms'));
    }

    /**
     * Tek bir platformun Buzdağı (Iceberg) Görünümü
     */
    public function show(Platform $platform)
    {
        $platform->load(['dataPoints.category', 'dataPoints.inferenceRules', 'company']);
        
        // Kategori bazlı grupla (Buzdağı arayüzü için)
        $groupedData = $platform->dataPoints->groupBy('category.name');
        
        // Gölge profil analizi
        $shadowProfile = $this->inferenceService->getShadowProfile($platform);

        return view('mirror.show', compact('platform', 'groupedData', 'shadowProfile'));
    }

    /**
     * İki platformu karşılaştıran Versus Modu
     */
    public function compare(Request $request)
    {
        $platforms = Platform::all();
        $platformA = null;
        $platformB = null;
        $comparison = [];

        if ($request->has('a') && $request->has('b')) {
            $platformA = Platform::where('slug', $request->query('a'))->firstOrFail();
            $platformB = Platform::where('slug', $request->query('b'))->firstOrFail();
            
            $comparison = $this->inferenceService->comparePlatforms($platformA, $platformB);
        }

        return view('mirror.versus', compact('platforms', 'platformA', 'platformB', 'comparison'));
    }
}
