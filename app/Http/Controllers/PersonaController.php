<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;

class PersonaController extends Controller
{
    public function show(Request $request)
    {
        $visitorId = $request->session()->get('digital_mirror_visitor_id');
        
        // If no simulation was run, redirect to home or show a warning
        if (!$visitorId) {
            return redirect('/')->with('error', 'Önce ana sayfadan çerez simülasyonunu çalıştırmalısınız.');
        }

        $visitor = Visitor::find($visitorId);
        
        if (!$visitor) {
            return redirect('/')->with('error', 'Simülasyon verisi bulunamadı.');
        }

        // --- Çıkarım Motoru (Inference Engine) ---
        $inferences = [];
        $os = strtolower($visitor->os);
        $browser = strtolower($visitor->browser);
        $resolution = $visitor->screen_resolution;

        // 1. İşletim Sistemi / Cihaz Çıkarımı
        if (str_contains($os, 'mac') || str_contains($os, 'ios') || str_contains($os, 'iphone')) {
            $inferences[] = [
                'title' => 'Yüksek Gelir Segmenti Hedefi',
                'desc' => 'Apple ekosistemi kullanımı tespit edildi. Reklam ağları tarafından "Premium Ürün" reklamlarına daha açık ve alım gücü yüksek bir profil olarak etiketlendiniz.',
                'color' => 'emerald'
            ];
        } elseif (str_contains($os, 'linux')) {
            $inferences[] = [
                'title' => 'Teknoloji / Yazılım İlgisi',
                'desc' => 'Linux tabanlı işletim sistemi kullanımı. Mahremiyet bilinci yüksek, teknolojiye hakim ve muhtemelen yazılım/bilişim sektöründe.',
                'color' => 'blue'
            ];
        } else {
            $inferences[] = [
                'title' => 'Genel Tüketici Profili',
                'desc' => 'Yaygın bir işletim sistemi (Windows/Android) kullanıyorsunuz. Standart tüketici algoritmalarına tabi tutuluyorsunuz.',
                'color' => 'gray'
            ];
        }

        // 2. Saat Dilimi ve Psikolojik Durum Çıkarımı
        $hour = (int) date('H');
        if ($hour >= 0 && $hour < 6) {
            $inferences[] = [
                'title' => 'Gece Kuşu / Dürtüsel Alışveriş Potansiyeli',
                'desc' => 'Gece yarısından sonra aktifsiniz. Ad-Network algoritmaları bu saatlerde iradenin zayıfladığını bilir ve "Dürtüsel (Impulsive) Alışveriş" reklamlarını artırır.',
                'color' => 'red'
            ];
        } elseif ($hour >= 9 && $hour <= 17) {
            $inferences[] = [
                'title' => 'Mesai Saati Aktivesi',
                'desc' => 'Gündüz/Mesai saatlerinde aktifsiniz. Muhtemelen bir ofis veya çalışma ortamından bağlanıyorsunuz. B2B ve kariyer reklamları için hedeflenebilirsiniz.',
                'color' => 'amber'
            ];
        }

        // 3. Ekran Çözünürlüğü Çıkarımı
        if ($resolution) {
            $parts = explode('x', $resolution);
            if (count($parts) == 2 && (int)$parts[0] >= 2560) {
                $inferences[] = [
                    'title' => 'Profesyonel Donanım / Oyuncu',
                    'desc' => 'Çok yüksek ekran çözünürlüğü (2K/4K). Üst düzey donanım kullanıcısı, oyuncu veya tasarımcı persona\'sına yerleştirildiniz.',
                    'color' => 'purple'
                ];
            }
        }

        // 4. Tarayıcı Çıkarımı
        if (str_contains($browser, 'chrome')) {
            $inferences[] = [
                'title' => 'Google Ekosistemine Tam Entegre',
                'desc' => 'Google Chrome kullanıyorsunuz. Arama geçmişiniz, izlediğiniz YouTube videoları ve gezindiğiniz siteler Google tarafından doğrudan çapraz eşleştiriliyor.',
                'color' => 'cyan'
            ];
        }

        $thirdParties = [
            'Google Ads (DoubleClick)', 'Meta Pixel', 'Amazon Advertising', 'TikTok ByteSights',
            'Hotjar Analytics', 'Criteo Retargeting', 'Outbrain', 'Taboola', 'AppNexus', 'LiveRamp Identity'
        ];
        
        // Rastgele 5-7 tanesini seç (simülasyon için)
        shuffle($thirdParties);
        $activeTrackers = array_slice($thirdParties, 0, rand(5, 8));

        return view('mirror.persona', compact('visitor', 'inferences', 'activeTrackers'));
    }
}
