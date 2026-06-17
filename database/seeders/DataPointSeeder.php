<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DataCategory;
use App\Models\DataPoint;
use App\Models\InferenceRule;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DataPointSeeder extends Seeder
{
    /**
     * Platform slug → Company slug eşleştirmesi.
     * Yeni platform eklendiğinde buraya satır eklenir.
     */
    private array $platformCompanyMap = [
        'whatsapp'  => 'meta',
        'instagram' => 'meta',
        'facebook'  => 'meta',
        'threads'   => 'meta',
        'youtube'   => 'alphabet',
        'google'    => 'alphabet',
        'gmail'     => 'alphabet',
        'tiktok'    => 'bytedance',
        'x'         => 'x-corp',
        'twitter'   => 'x-corp',
        'reddit'    => null,
        'snapchat'  => null,
    ];

    /**
     * Platform adı → UI rengi
     */
    private array $platformColors = [
        'whatsapp'  => '#25D366',
        'instagram' => '#E1306C',
        'facebook'  => '#1877F2',
        'youtube'   => '#FF0000',
        'tiktok'    => '#ffffff',
        'x'         => '#ffffff',
        'twitter'   => '#1DA1F2',
        'reddit'    => '#FF4500',
    ];

    public function run(): void
    {
        // Temiz bir başlangıç için eski verileri sil
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\InferenceRule::truncate();
        \App\Models\DataPoint::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $dataDir = database_path('data');
        $files   = glob($dataDir . '/*.json');

        if (empty($files)) {
            $this->command->warn('⚠ database/data/ klasöründe JSON bulunamadı.');
            return;
        }

        foreach ($files as $file) {
            $basename = pathinfo($file, PATHINFO_FILENAME);

            // Şablon dosyasını atla
            if (str_starts_with($basename, '_')) {
                continue;
            }

            $raw = file_get_contents($file);
            $data = json_decode($raw, true);

            if (json_last_error() !== JSON_ERROR_NONE || empty($data['data_points'])) {
                $this->command->warn("⚠ {$basename}.json okunamadı veya boş, atlanıyor.");
                continue;
            }

            // Platform ve şirket bilgilerini çıkar
            $platformName  = $data['platform'] ?? ucfirst($basename);
            $platformSlug  = Str::slug($platformName);
            $companySlug   = $this->platformCompanyMap[$platformSlug] ?? null;
            $company       = $companySlug ? Company::where('slug', $companySlug)->first() : null;
            $platformColor = $this->platformColors[$platformSlug] ?? '#6366f1';

            $platform = Platform::firstOrCreate(
                ['slug' => $platformSlug],
                [
                    'company_id'    => $company?->id,
                    'name'          => $platformName,
                    'primary_color' => $platformColor,
                ]
            );

            $this->command->info("🔄 İşleniyor: {$platformName} (" . count($data['data_points']) . " veri noktası)");

            foreach ($data['data_points'] as $dp) {
                // Kategori adını normalize et → 4 kanonik kategoriden birine çevir
                $categoryName = $this->normalizeCategory($dp['category'] ?? '');
                $category     = DataCategory::where('name', $categoryName)->first();

                if (!$category) {
                    $this->command->warn("  ⚠ Kategori bulunamadı: '{$dp['category']}' → '{$categoryName}'");
                    continue;
                }

                // Orijinal ismi koru — normalleştirme sadece çapraz analiz içindir
                $dataPoint = DataPoint::create([
                    'platform_id'       => $platform->id,
                    'category_id'       => $category->id,
                    'data_name'         => $dp['data_name'],
                    'description'       => $dp['description'],
                    'evidence_quote'    => $dp['evidence_quote'],
                    'collection_status' => $dp['collection_status'] ?? 'collected',
                ]);

                // JSON'da inference_rules varsa onları kullan, yoksa otomatik üret
                $rules = $dp['inference_rules'] ?? $this->generateInferenceRules($dp, $categoryName);

                foreach ($rules as $rule) {
                    InferenceRule::create([
                        'data_point_id'  => $dataPoint->id,
                        'logic_rule'     => $rule['logic_rule'] ?? ['auto_generated' => true, 'source' => 'seeder'],
                        'inferred_result'=> $rule['inferred_result'],
                        'weight'         => $rule['weight'],
                    ]);
                }
            }

            $this->command->info("  ✓ {$platformName} tamamlandı.");
        }
    }

    /**
     * Veri isimlerini standart bir yapıya sokar.
     * Bu sayede "IP Adresi" ve "IP Bilgisi" gibi farklı isimler
     * tek bir "Ağ ve IP Bilgileri" başlığında toplanır ve çapraz analiz çalışır.
     */
    private function normalizeDataName(string $name): string
    {
        $lower = mb_strtolower($name, 'UTF-8');

        $map = [
            'ip'            => 'Ağ ve IP Bilgileri',
            'network'       => 'Ağ ve IP Bilgileri',
            'cihaz'         => 'Cihaz Bilgileri',
            'device'        => 'Cihaz Bilgileri',
            'model'         => 'Cihaz Bilgileri',
            'konum'         => 'Konum Verisi',
            'lokasyon'      => 'Konum Verisi',
            'gps'           => 'Konum Verisi',
            'location'      => 'Konum Verisi',
            'rehber'        => 'Rehber ve İletişim',
            'contact'       => 'Rehber ve İletişim',
            'mesaj'         => 'Mesajlaşma İçeriği',
            'message'       => 'Mesajlaşma İçeriği',
            'çerez'         => 'Çerez ve İzleme',
            'cookie'        => 'Çerez ve İzleme',
            'reklam'        => 'Reklam ve İlgi Alanları',
            'ads'           => 'Reklam ve İlgi Alanları',
            'satın alma'    => 'Finansal İşlemler',
            'purchase'      => 'Finansal İşlemler',
            'kredi kartı'   => 'Finansal İşlemler',
            'alışveriş'     => 'Finansal İşlemler',
            'arama'         => 'Arama Geçmişi',
            'search'        => 'Arama Geçmişi',
            'izleme'        => 'İzleme Geçmişi',
            'watch'         => 'İzleme Geçmişi',
        ];

        foreach ($map as $key => $standard) {
            if (str_contains($lower, $key)) {
                return $standard;
            }
        }

        return $name; // Eşleşme yoksa orijinali koru
    }

    /**
     * JSON'daki kategori adını 4 kanonik kategoriden birine normalize eder.
     * Türkçe ve İngilizce anahtar kelimeler desteklenir.
     */
    private function normalizeCategory(string $category): string
    {
        $lower = mb_strtolower($category, 'UTF-8');

        if (
            str_contains($lower, 'kimlik') ||
            str_contains($lower, 'finans') ||
            str_contains($lower, 'identity') ||
            str_contains($lower, 'finance')
        ) {
            return 'Kimlik & Finans';
        }

        if (
            str_contains($lower, 'cihaz') ||
            str_contains($lower, 'device') ||
            str_contains($lower, 'network') ||
            str_contains($lower, 'ağ')
        ) {
            return 'Cihaz & Ağ';
        }

        if (
            str_contains($lower, 'davranış') ||
            str_contains($lower, 'etkileşim') ||
            str_contains($lower, 'behavioral') ||
            str_contains($lower, 'behaviour')
        ) {
            return 'Davranışsal';
        }

        if (
            str_contains($lower, 'sosyal') ||
            str_contains($lower, 'ilgi') ||
            str_contains($lower, 'social') ||
            str_contains($lower, 'interest')
        ) {
            return 'Sosyal & İlgi Alanı';
        }

        if (
            str_contains($lower, 'konum') ||
            str_contains($lower, 'fiziksel') ||
            str_contains($lower, 'location') ||
            str_contains($lower, 'physical')
        ) {
            return 'Konum';
        }

        // Eşleşme bulunamazsa varsayılan
        return 'Davranışsal';
    }

    /**
     * JSON'da inference_rules yoksa, veri kategorisine ve adına göre
     * anlamlı çıkarım kuralları otomatik üretir.
     */
    private function generateInferenceRules(array $dp, string $category): array
    {
        $dataName = mb_strtolower($dp['data_name'] ?? '', 'UTF-8');

        // Spesifik veri adına göre özel kurallar
        if (str_contains($dataName, 'pil') || str_contains($dataName, 'batarya') || str_contains($dataName, 'battery')) {
            return [[
                'logic_rule'      => ['trigger' => 'low_battery_pattern', 'threshold' => 'battery < 20%', 'frequency' => 'daily'],
                'inferred_result' => 'Düşük pil kullanım örüntüsü; ekonomik stres veya yoğun mobil bağımlılık göstergesi olabilir.',
                'weight'          => 5,
            ]];
        }

        if (str_contains($dataName, 'ip') || str_contains($dataName, 'ağ bağlantı')) {
            return [[
                'logic_rule'      => ['trigger' => 'ip_geolocation', 'precision' => 'city_level'],
                'inferred_result' => 'IP adresi üzerinden şehir ve mahalle düzeyinde konum tespiti yapılabilir; VPN kullanmıyorsa ev veya iş adresi tespit edilebilir.',
                'weight'          => 7,
            ]];
        }

        if (str_contains($dataName, 'konum') || str_contains($dataName, 'gps') || str_contains($dataName, 'location')) {
            return [[
                'logic_rule'      => ['trigger' => 'location_cluster', 'method' => 'frequented_locations'],
                'inferred_result' => 'Ev, iş yeri ve sık ziyaret edilen mekanlar tespit edilebilir. Günlük rutin, alışkanlık ve sosyal çevre haritası çıkarılabilir.',
                'weight'          => 10,
            ]];
        }

        if (str_contains($dataName, 'mesaj') || str_contains($dataName, 'message')) {
            return [[
                'logic_rule'      => ['trigger' => 'message_metadata', 'data' => ['frequency', 'recipients', 'timestamps']],
                'inferred_result' => 'Kiminle, ne zaman ve ne sıklıkla iletişim kurulduğu bilinir. Sosyal ağ haritası ve kişisel ilişki profili oluşturulabilir.',
                'weight'          => 9,
            ]];
        }

        if (str_contains($dataName, 'ödeme') || str_contains($dataName, 'kredi kartı') || str_contains($dataName, 'satın alma') || str_contains($dataName, 'purchase')) {
            return [[
                'logic_rule'      => ['trigger' => 'financial_transaction', 'signals' => ['amount', 'frequency', 'category']],
                'inferred_result' => 'Gelir düzeyi, harcama alışkanlıkları ve finansal davranış profili çıkarılabilir. Hedefli finansal ürün reklamları için kullanılabilir.',
                'weight'          => 9,
            ]];
        }

        if (str_contains($dataName, 'rehber') || str_contains($dataName, 'kişi') || str_contains($dataName, 'contact')) {
            return [[
                'logic_rule'      => ['trigger' => 'social_graph', 'method' => 'contact_upload'],
                'inferred_result' => 'Henüz platforma katılmamış kişilerin bile profili oluşturulabilir ("gölge profil"). Sosyal ağ analizi ile kullanıcının çevresi ve demografisi tahmin edilebilir.',
                'weight'          => 8,
            ]];
        }

        if (str_contains($dataName, 'ses') || str_contains($dataName, 'audio') || str_contains($dataName, 'konuşma') || str_contains($dataName, 'speech')) {
            return [[
                'logic_rule'      => ['trigger' => 'voice_analysis', 'method' => 'speech_to_text'],
                'inferred_result' => 'Ses tonlaması, konuşma hızı ve içerik analizi ile duygusal durum ve ilgi alanları tespit edilebilir.',
                'weight'          => 8,
            ]];
        }

        if (str_contains($dataName, 'yüz') || str_contains($dataName, 'biyometrik') || str_contains($dataName, 'face') || str_contains($dataName, 'biometric')) {
            return [[
                'logic_rule'      => ['trigger' => 'biometric_extraction', 'method' => 'facial_recognition'],
                'inferred_result' => 'Yüz tanıma verisi üçüncü taraflarla paylaşılabilir. Gerçek kimlik tespiti, duygusal durum analizi yapılabilir.',
                'weight'          => 10,
            ]];
        }

        // Kategoriye göre genel kurallar
        return match ($category) {
            'Kimlik & Finans' => [[
                'logic_rule'      => ['trigger' => 'identity_data_present', 'data_type' => 'PII'],
                'inferred_result' => 'Gerçek kimlik doğrulaması ve kişisel profil oluşturulabilir. Farklı platformlardaki verilerle çapraz eşleştirme yapılabilir.',
                'weight'          => 8,
            ]],
            'Cihaz & Ağ' => [[
                'logic_rule'      => ['trigger' => 'device_fingerprint', 'signals' => ['hardware', 'software', 'network']],
                'inferred_result' => 'Cihaz parmak izi oluşturulur. Farklı uygulamalar ve tarayıcılar arasında kullanıcı takibi yapılabilir. Gelir segmenti (premium/budget cihaz) tahmin edilebilir.',
                'weight'          => 6,
            ]],
            'Davranışsal' => [[
                'logic_rule'      => ['trigger' => 'behavioral_pattern', 'signals' => ['frequency', 'duration', 'content_type']],
                'inferred_result' => 'İçerik tüketim tercihleri, ilgi alanları ve alışkanlık profili oluşturulur. Hedefli reklam segmentine atanır.',
                'weight'          => 9,
            ]],
            'Konum' => [[
                'logic_rule'      => ['trigger' => 'location_history', 'precision' => 'high'],
                'inferred_result' => 'Günlük yaşam rutini, ziyaret edilen mekanlar ve hareket örüntüsü analiz edilir. Siyasi görüş, din ve yaşam tarzı tahmin edilebilir.',
                'weight'          => 10,
            ]],
            default => [[
                'logic_rule'      => ['trigger' => 'generic_data_collection'],
                'inferred_result' => 'Kullanıcı profili zenginleştirilir ve hedefleme hassasiyeti artırılır.',
                'weight'          => 5,
            ]],
        };
    }
}
