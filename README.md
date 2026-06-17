<div align="center">
  
# 🪞 Dijital Ayna (Digital Mirror)

**Veri Mahremiyeti ve Algoritmik Profilleme Üzerine Simülasyon Tabanlı Bir İnceleme**

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)](https://alpinejs.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)

</div>

---

## 📖 Proje Hakkında

**Dijital Ayna**, internet kullanıcılarının siber uzaydaki görünmez donanımsal ayak izlerini şeffaflaştırmayı hedefleyen interaktif bir farkındalık ve veri madenciliği simülasyonudur. Proje; sıradan bir çerez (cookie) onay afişinin arka planında çalışan algoritmaların, kullanıcıları nasıl profillediğini anlık olarak kullanıcının kendisine yansıtarak mahremiyet ihlallerini somutlaştırır.

Bu sistem, global şirketlerin gizlilik sözleşmelerinden (privacy policy) elde edilen parametrelere dayanarak tasarlanmış; **Web Programlama**, **Veri Madenciliği** ve **Bilgi Güvenliği** disiplinlerini tek bir çatı altında birleştiren akademik bir vaka çalışmasıdır.

## 🚀 Sistem Nasıl Çalışır?

Proje 3 temel modül üzerinden asenkron olarak çalışmaktadır:

### 1. 🍪 Çerez Simülasyonu & Veri Yakalama
Kullanıcı platforma girip çerez afişini onayladığı an, `VisitorService` mimarisi devreye girer. Kullanıcının IP adresi kriptografik olarak (SHA-256) maskelenir ve cihaz türü, işletim sistemi, ekran çözünürlüğü gibi donanımsal ayak izleri ilişkisel veritabanına kaydedilir.

### 2. 🧠 K-Means Kümeleme (Veri Madenciliği)
Toplanan ham veriler, sistemin arka planında çalışan makine öğrenmesi algoritmaları tarafından işlenir. Denetimsiz öğrenme modeli olan **K-Means Kümeleme** algoritması, kullanıcının sadece donanım ve zaman verilerine bakarak onu `"Gece Kuşu"`, `"Hareket Halindeki Kullanıcı"` gibi spesifik davranışsal personalara ayırır.

### 3. ⚖️ Kıyaslama Sayfası (Şeffaflık Paneli)
Sistemin nihai etkileşim noktasıdır. Kullanıcı kendi cihazından çekilen saf veriler ile, 3. taraf şirketlerin (K-Means algoritmasının) onu nasıl etiketlediğini yan yana görerek opak profilleme süreçleriyle yüzleşir. Ayrıca **"Vaka Analizi (Telefonum beni mi dinliyor?)"** sayfasında, donanım dinlemesi sanılan durumların aslında muazzam bir algoritmik öngörü başarısı olduğu verilerle kanıtlanır.

---

## 🛠️ Teknoloji Yığını

- **Backend:** Laravel 11+
- **Frontend:** Blade Templates, Alpine.js, TailwindCSS
- **Asset Yönetimi:** Vite
- **Veritabanı:** SQLite / MySQL / PostgreSQL
- **Veri Madenciliği Analizi:** K-Means Clustering Algoritması (Veri setleri üzerinden segmentasyon simülasyonu)

---

## ⚙️ Kurulum ve Çalıştırma

Projeyi yerel ortamınızda (local) çalıştırmak için aşağıdaki adımları izleyebilirsiniz.

### Gereksinimler
- PHP 8.2+
- Composer
- Node.js & NPM

### Kurulum Adımları

1. **Projeyi Klonlayın:**
   ```bash
   git clone https://github.com/kullaniciadi/digital-mirror.git
   cd digital-mirror
