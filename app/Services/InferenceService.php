<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Platform;

class InferenceService
{
    /**
     * Belirli bir platform için kullanıcının gölge profilini (shadow profile) hesaplar.
     * Ham veri noktalarını ve çıkarım kurallarını toplayıp ağırlıklı bir puanlama yapar.
     *
     * @param Platform $platform
     * @param array $userInputs Gelişmiş simülasyon için kullanıcının aktif ettiği veri noktaları (opsiyonel)
     * @return array
     */
    public function getShadowProfile(Platform $platform, array $userInputs = []): array
    {
        $dataPoints = $platform->dataPoints()->with('inferenceRules')->get();
        
        $totalWeight = 0;
        $inferences = [];
        $categories = [];

        foreach ($dataPoints as $dp) {
            // Eğer spesifik inputlar verilmişse ve bu veri noktası seçilmemişse atla
            if (!empty($userInputs) && !in_array($dp->id, $userInputs)) {
                continue;
            }

            foreach ($dp->inferenceRules as $rule) {
                $totalWeight += $rule->weight;
                $inferences[] = [
                    'data_name' => $dp->data_name,
                    'result' => $rule->inferred_result,
                    'weight' => $rule->weight,
                    'category' => $dp->category->name
                ];

                if (!isset($categories[$dp->category->name])) {
                    $categories[$dp->category->name] = 0;
                }
                $categories[$dp->category->name] += $rule->weight;
            }
        }

        // Puanı 100 üzerinden normalize et (Maksimum teorik ağırlığı varsayalım, örneğin 50 üzerinden)
        // Basit bir normalizasyon: (Toplam Ağırlık / Beklenen Maksimum) * 100
        $maxPossibleWeight = count($dataPoints) * 10; // Her biri max 10 olsa
        $score = $maxPossibleWeight > 0 ? round(($totalWeight / $maxPossibleWeight) * 100) : 0;

        // En baskın kategoriyi bul
        arsort($categories);
        $dominantCategory = key($categories);

        return [
            'platform' => $platform->name,
            'total_data_points' => count($dataPoints),
            'shadow_score' => $score,
            'dominant_category' => $dominantCategory,
            'insights' => $inferences
        ];
    }

    /**
     * İki platformun belirli bir kategorideki veri toplama pratiklerini kıyaslar.
     * (Versus Modu için)
     *
     * @param Platform $a
     * @param Platform $b
     * @return array
     */
    public function comparePlatforms(Platform $a, Platform $b): array
    {
        $aCategories = $a->dataPoints()->with('category')->get()->groupBy('category.name');
        $bCategories = $b->dataPoints()->with('category')->get()->groupBy('category.name');

        // Kategori isimlerindeki parantez içi açıklamaları kaldır
        // "Cihaz ve Ağ Bilgileri (Device & Network)" → "Cihaz ve Ağ Bilgileri"
        $stripParens = fn(string $name): string => trim(preg_replace('/\s*\(.*?\)/', '', $name));

        $aCats = [];
        foreach ($aCategories as $catName => $items) {
            $key = $stripParens($catName);
            $aCats[$key] = array_merge($aCats[$key] ?? [], $items->pluck('data_name')->toArray());
        }

        $bCats = [];
        foreach ($bCategories as $catName => $items) {
            $key = $stripParens($catName);
            $bCats[$key] = array_merge($bCats[$key] ?? [], $items->pluck('data_name')->toArray());
        }

        $allCategoryNames = collect(array_keys($aCats))->merge(array_keys($bCats))->unique();
        $comparison = [];

        foreach ($allCategoryNames as $catName) {
            $aNames = collect($aCats[$catName] ?? []);
            $bNames = collect($bCats[$catName] ?? []);

            $comparison[$catName] = [
                'shared' => $aNames->intersect($bNames)->values()->toArray(),
                'only_a' => $aNames->diff($bNames)->values()->toArray(),
                'only_b' => $bNames->diff($aNames)->values()->toArray(),
            ];
        }

        return $comparison;
    }

    /**
     * Bir şirketin (Meta, Alphabet vb.) tüm platformlarını kapsayan ekosistem görünümünü oluşturur.
     * Çapraz veri birleştirmenin (cross-platform tracking) tehlikelerini gösterir.
     *
     * @param Company $company
     * @return array
     */
    public function getEcosystemProfile(Company $company): array
    {
        $platforms = $company->platforms()->with('dataPoints.inferenceRules', 'dataPoints.category')->get();
        
        $totalDataPoints = 0;
        $crossPlatformData = [];
        $combinedCategories = [];

        foreach ($platforms as $platform) {
            $totalDataPoints += $platform->dataPoints->count();
            
            foreach ($platform->dataPoints as $dp) {
                // Çapraz eşleştirme için canonical isim kullan
                // (Örn: "IP Adresi" ve "IP Bilgisi" → ikisi de "Ağ ve IP Bilgileri")
                $canonicalName = $this->normalizeDataName($dp->data_name);
                $key = $dp->category->name . ' — ' . $canonicalName;
                
                if (!isset($crossPlatformData[$key])) {
                    $crossPlatformData[$key] = [];
                }
                $crossPlatformData[$key][] = $platform->name;

                // Kategori ağırlıklarını birleştir
                if (!isset($combinedCategories[$dp->category->name])) {
                    $combinedCategories[$dp->category->name] = 0;
                }
                
                foreach ($dp->inferenceRules as $rule) {
                    $combinedCategories[$dp->category->name] += $rule->weight;
                }
            }
        }

        // 1'den fazla platformda toplanan verileri filtrele
        $overlappingData = array_filter($crossPlatformData, function($platforms) {
            return count($platforms) > 1;
        });

        arsort($combinedCategories);

        return [
            'company' => $company->name,
            'total_platforms' => $platforms->count(),
            'total_data_points' => $totalDataPoints,
            'overlapping_data' => $overlappingData, // Ekosistemdeki çapraz izlenen veriler
            'strongest_profiling_area' => key($combinedCategories)
        ];
    }
    /**
     * Şirket bazlı (Meta, Alphabet vb.) çapraz çıkarım analizi yapar.
     * Birden fazla platformdan gelen verileri birleştirerek "Master Persona" oluşturur.
     */
    public function getMasterInference(Company $company): array
    {
        $platforms = $company->platforms()->with('dataPoints.inferenceRules')->get();
        $allRules = [];
        $platformWeights = [];

        foreach ($platforms as $platform) {
            foreach ($platform->dataPoints as $dp) {
                foreach ($dp->inferenceRules as $rule) {
                    $allRules[] = [
                        'platform' => $platform->name,
                        'category' => $dp->category->name,
                        'result' => $rule->inferred_result,
                        'weight' => $rule->weight
                    ];
                }
            }
        }

        // Karmaşık çıkarım mantığı (Örn: Cihaz + Lokasyon + Harcama = Alım Gücü)
        $masterInferences = [];
        
        // 1. Yaşam Standartı Çıkarımı
        $financialWeight = collect($allRules)->where('category', 'Kimlik & Finans')->sum('weight');
        $deviceWeight = collect($allRules)->where('category', 'Cihaz & Ağ')->sum('weight');
        
        if ($financialWeight > 10 && $deviceWeight > 10) {
            $masterInferences[] = [
                'title' => 'Yüksek Alım Gücü ve Tüketim Potansiyeli',
                'desc' => "{$company->name} ekosistemi, cihaz segmentiniz ve finansal etkileşimleriniz üzerinden sizin 'Yüksek Gelir Grubu' içinde olduğunuzu %92 doğrulukla tahmin ediyor.",
                'confidence' => '92%'
            ];
        }

        // 2. Sosyal Etki Çıkarımı
        $socialWeight = collect($allRules)->where('category', 'Sosyal & İlgi Alanı')->sum('weight');
        if ($socialWeight > 15) {
            $masterInferences[] = [
                'title' => 'Dijital Kanaat Önderi / Sosyal Aktif',
                'desc' => "Farklı platformlardaki (örn: Instagram ve WhatsApp) yoğun sosyal etkileşimleriniz, topluluklar üzerinde etki bırakma potansiyelinizin yüksek olduğunu gösteriyor.",
                'confidence' => '88%'
            ];
        }

        // 3. Davranışsal Tahmin
        if (count($platforms) >= 3) {
            $masterInferences[] = [
                'title' => 'Kusursuz Davranışsal Takip',
                'desc' => "En az " . count($platforms) . " farklı uygulamadan gelen verileriniz çapraz sorgulandığı için, reklam ağları bir sonraki satın alma işleminizi gerçekleşmeden 48 saat önce tahmin edebiliyor.",
                'confidence' => '95%'
            ];
        }

        return [
            'master_persona' => $masterInferences,
            'risk_level' => count($masterInferences) > 2 ? 'KRİTİK' : 'YÜKSEK'
        ];
    }

    /**
     * Veri isimlerini canonical forma çevirir.
     * Bu metot veritabanını DEĞİŞTİRMEZ — sadece runtime çapraz analiz için kullanılır.
     */
    private function normalizeDataName(string $name): string
    {
        $lower = mb_strtolower($name, 'UTF-8');

        $map = [
            'ip'         => 'Ağ ve IP Bilgileri',
            'network'    => 'Ağ ve IP Bilgileri',
            'cihaz'      => 'Cihaz Bilgileri',
            'device'     => 'Cihaz Bilgileri',
            'konum'      => 'Konum Verisi',
            'lokasyon'   => 'Konum Verisi',
            'gps'        => 'Konum Verisi',
            'location'   => 'Konum Verisi',
            'rehber'     => 'Rehber ve İletişim',
            'contact'    => 'Rehber ve İletişim',
            'mesaj'      => 'Mesajlaşma İçeriği',
            'message'    => 'Mesajlaşma İçeriği',
            'çerez'      => 'Çerez ve İzleme',
            'cookie'     => 'Çerez ve İzleme',
            'reklam'     => 'Reklam ve İlgi Alanları',
            'ads'        => 'Reklam ve İlgi Alanları',
            'satın alma' => 'Finansal İşlemler',
            'purchase'   => 'Finansal İşlemler',
            'kredi'      => 'Finansal İşlemler',
            'alışveriş'  => 'Finansal İşlemler',
            'arama'      => 'Arama Geçmişi',
            'search'     => 'Arama Geçmişi',
            'izleme'     => 'İzleme Geçmişi',
            'watch'      => 'İzleme Geçmişi',
        ];

        foreach ($map as $key => $standard) {
            if (str_contains($lower, $key)) {
                return $standard;
            }
        }

        return $name;
    }
}
