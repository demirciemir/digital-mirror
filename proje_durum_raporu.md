# 🪞 Digital Mirror - Proje Durum Raporu (Sprint 0 & 1 Sonu)

Bu rapor, Digital Mirror projesinin gelişim sürecini, şu ana kadar tamamlanan aşamaları ve özellikle **Big Data (Büyük Veri)** odaklı gelecek planlarını özetlemektedir.

---

## ✅ 1. Bölüm: Şu Ana Kadar Neler Yapıldı? (Sprint 0 - 1)

Projenin ilk iki aşamasında (Sprint 0 ve Sprint 1), teknik altyapı ve temel kullanıcı deneyimi kurulmuştur.

### 🏗️ Sprint 0: Görsel Kimlik ve Temel Arayüz
*   **Premium Dark UI:** Projenin "Digital Mirror" (Dijital Ayna) konseptine uygun, modern, karanlık ve şeffaflık odaklı (glassmorphism) bir landing page tasarlandı.
*   **Teknoloji Stack'i:** Laravel 11+, Alpine.js, TailwindCSS ve Vite entegrasyonu tamamlandı.
*   **Navigasyon ve Layout:** Tüm sayfalarda tutarlı bir deneyim sunacak ana şablon (`app.blade.php`) ve `public-nav` bileşenleri oluşturuldu.

### 🍪 Sprint 1: Veri Toplama ve Cookie Consent Simülatörü
*   **Çerez Onay Mekanizması:** Alpine.js kullanılarak gerçek hayattaki çerez bannerlarını taklit eden interaktif bir yapı kuruldu.
*   **Veri Toplama Altyapısı (`VisitorService`):** Kullanıcı "Kabul Et" butonuna bastığı anda; IP hash, User-Agent, cihaz tipi, işletim sistemi, tarayıcı, ekran çözünürlüğü ve dil gibi verileri anonimleştirerek toplayan backend servisi yazıldı.
*   **Veritabanı Mimarisi:** Ziyaretçilerin ve verdikleri onayların (`visitors` ve `cookie_consents`) kayıt altına alınacağı ilişkisel veritabanı şeması oluşturuldu.

---

## 🚀 2. Bölüm: Önümüzdeki Adımlar ve Big Data Vizyonu

Projenin asıl akademik ve teknik "wow" etkisi yaratacak kısmı olan **Veri Madenciliği (Data Mining)** ve **Büyük Veri** entegrasyonu önümüzdeki sprintlerde gerçekleştirilecektir.

### 📊 Sprint 3: Big Data ve Kullanıcı Segmentasyonu
Bu aşama, projenin "Big Data" dersi/konusu kapsamında değerlendirilebileceği teknik kısımdır:
*   **K-Means Clustering (Kümeleme):** Toplanan veriler (cihaz türü, ziyaret saati, lokasyon, tarayıcı vb.) kullanılarak kullanıcılar belirli "Persona"lara ayrılacaktır.
*   **Feature Extraction (Özellik Çıkarımı):** Veri setinden anlamlı özellikler çıkarılarak (örneğin: gece girenler = "Gece Kuşu", mobil girenler = "Hareket Halindeki Kullanıcı") bir veri madenciliği modeli simüle edilecektir.
*   **Hedefleme Simülasyonu:** Büyük veri şirketlerinin (Google, Meta vb.) bu verileri nasıl kullanarak sizi segmente ettiğini görselleştiren bir "Kümeleme Haritası" (Cluster Map) oluşturulacaktır.

### 🪞 Sprint 2: Dijital Ayna (Mirror) Paneli
*   Kullanıcıya toplanan verilerin ne anlama geldiğini gösteren şeffaf bir dashboard sunulacak.
*   "Seni böyle görüyorlar" mottosuyla, 3. parti şirketlere giden veri akışı animasyonlarla gösterilecek.

### 📈 Sprint 4 & 5: Admin Analytics ve Yayına Alım
*   Tüm ziyaretçilerin verilerinin anonim olarak analiz edildiği genel bir istatistik paneli (Big Data Analytics) kurulacak.
*   Proje canlı ortama (Railway/VPS) taşınarak sunuma hazır hale getirilecek.

---

## 🎓 Hocaya Sunum İçin Önemli Notlar
*   **Farkındalık Projesi:** Bu sadece bir web sitesi değil, KVKK/GDPR süreçlerinin arka planını kullanıcıya şeffaf bir şekilde gösteren bir "farkındalık aracı"dır.
*   **Akademik Kapsam:** Proje; **Web Programlama** (Laravel/MVC), **Veri Madenciliği** (Clustering/Profiling) ve **Bilgi Güvenliği** (Anonimizasyon) alanlarını bir araya getirmektedir.
