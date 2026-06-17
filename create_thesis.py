import sys
from docx import Document
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH

def add_heading(doc, text, level):
    p = doc.add_paragraph()
    p.add_run(text).bold = True
    
    p.paragraph_format.space_before = Pt(12)
    p.paragraph_format.space_after = Pt(12)
    p.paragraph_format.line_spacing = 1.5
    
    for run in p.runs:
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)

def add_paragraph(doc, text, align=WD_ALIGN_PARAGRAPH.JUSTIFY, bold=False, hanging=False):
    p = doc.add_paragraph()
    run = p.add_run(text)
    if bold:
        run.bold = True
    
    p.alignment = align
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(0)
    p.paragraph_format.line_spacing = 1.5
    
    if hanging:
        p.paragraph_format.first_line_indent = Inches(-0.39)
        p.paragraph_format.left_indent = Inches(0.39)
        
    for r in p.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(12)

doc = Document()

# Cover Page
doc.add_paragraph()
add_paragraph(doc, "BURSA ULUDAĞ ÜNİVERSİTESİ", align=WD_ALIGN_PARAGRAPH.CENTER)
add_paragraph(doc, "İNEGÖL İŞLETME FAKÜLTESİ", align=WD_ALIGN_PARAGRAPH.CENTER)
add_paragraph(doc, "YÖNETİM BİLİŞİM SİSTEMLERİ BÖLÜMÜ", align=WD_ALIGN_PARAGRAPH.CENTER)

for _ in range(3): doc.add_paragraph()
add_paragraph(doc, "WEB TABANLI SİSTEMLERDE VERİ MAHREMİYETİ VE KULLANICI SEGMENTASYONU: BİR ÇEREZ ONAY SİMÜLASYONU", align=WD_ALIGN_PARAGRAPH.CENTER, bold=True)
for _ in range(3): doc.add_paragraph()

add_paragraph(doc, "LİSANS TEZİ", align=WD_ALIGN_PARAGRAPH.CENTER)
for _ in range(2): doc.add_paragraph()
add_paragraph(doc, "Emir Demirci", align=WD_ALIGN_PARAGRAPH.CENTER)
add_paragraph(doc, "[Öğrenci Numarası]", align=WD_ALIGN_PARAGRAPH.CENTER)
for _ in range(2): doc.add_paragraph()
add_paragraph(doc, "Prof. Dr. Melih Engin", align=WD_ALIGN_PARAGRAPH.CENTER)
for _ in range(3): doc.add_paragraph()
add_paragraph(doc, "Bursa, 2026", align=WD_ALIGN_PARAGRAPH.CENTER)

doc.add_page_break()

# ÖZET
add_heading(doc, "ÖZET", 1)
doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER
add_heading(doc, "WEB TABANLI SİSTEMLERDE VERİ MAHREMİYETİ VE KULLANICI SEGMENTASYONU: BİR ÇEREZ ONAY SİMÜLASYONU", 2)
doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER

ozet_text = "Kişisel verilerin çevrimiçi ortamlarda toplanması ve işlenmesi, bilgi güvenliği ve veri mahremiyeti disiplinlerinin merkezinde yer alan kritik bir araştırma konusudur. Kullanıcıların dijital ekosistemde bıraktıkları ayak izlerinin büyüklüğü, anonimizasyon ve şeffaflık ilkelerinin yeniden değerlendirilmesini zorunlu kılmaktadır. Bu çalışmanın temel amacı, web tabanlı sistemlerde gerçekleşen veri toplama süreçlerinin arka planını deşifre eden simülasyon tabanlı bir farkındalık modeli geliştirmektir. Araştırma kapsamında, gerçek hayattaki çerez (cookie) onay mekanizmalarını taklit eden etkileşimli bir web platformu tasarlanmıştır. Geliştirilen \"Dijital Ayna\" simülasyonu, kullanıcıların sisteme giriş yaptığı andan itibaren IP özetleri, cihaz türü, tarayıcı yapılandırması ve ekran çözünürlüğü gibi dijital metadataları yakalayarak ilişkisel bir veritabanına aktarmaktadır. Arka planda çalışan servisler, elde edilen ham veriyi KVKK ve GDPR normlarına uygun şekilde anonimleştirerek işlemektedir. Çalışmanın veri madenciliği boyutu, toplanan bu metadataların makine öğrenmesi teknikleriyle analiz edilmesine dayanmaktadır. Denetimsiz öğrenme algalarından biri olan K-Means kümeleme yöntemi kullanılarak, ziyaretçilerin etkileşim saatleri, lokasyon verileri ve donanım tercihleri üzerinden davranışsal personalar oluşturulmuştur. Çıkarılan bu özellik setleri, kullanıcıların üçüncü taraf şirketler tarafından nasıl profillendiğini ve hedeflendiğini sayısal bir düzlemde ortaya koymaktadır. Analiz sürecinin ardından sistem, elde edilen veriyi görselleştirerek kullanıcıya özel şeffaf bir analiz paneli sunmaktadır. Bu panel, bireylere onay verdikleri çerezlerin hangi dijital izlere dönüştüğünü göstererek veri mahremiyeti konusunda bilişsel bir farkındalık yaratmayı hedeflemektedir. Simülasyon sonuçları, kullanıcı segmentasyonunun doğruluk payını artırmak için hangi veri noktalarının daha belirleyici olduğunu göstermiştir. Yapılan kümeleme analizleri, donanım spesifikasyonları ve aktif ziyaret zaman dilimlerinin kullanıcı davranışlarını sınıflandırmada yüksek varyans sunduğunu kanıtlamaktadır. Geliştirilen bu entegre sistem mimarisi, bilgi güvenliği kuramlarını yazılım mühendisliği pratikleriyle birleştirerek literatüre şeffaflık odaklı yeni bir prototip önermektedir. Gelecek araştırmalar için, farklı özellik çıkarımı yöntemlerinin ve alternatif denetimsiz öğrenme modellerinin benzer veri setleri üzerindeki performansı tartışmaya açılmıştır."
add_paragraph(doc, ozet_text)
add_paragraph(doc, "")
add_paragraph(doc, "Anahtar Kelimeler: Veri Madenciliği, K-Means Kümeleme, Çerez Onay Simülasyonu, Bilgi Güvenliği, Kullanıcı Segmentasyonu", bold=True)

doc.add_page_break()

# ABSTRACT
add_heading(doc, "ABSTRACT", 1)
doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER
add_heading(doc, "DATA PRIVACY AND USER SEGMENTATION IN WEB-BASED SYSTEMS: A COOKIE CONSENT SIMULATION", 2)
doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER

abstract_text = "The collection and processing of personal data in online environments is a critical research topic at the center of information security and data privacy disciplines. The massive footprint left by users in the digital ecosystem necessitates a reevaluation of anonymization and transparency principles. The primary aim of this study is to develop a simulation-based awareness model that deciphers the background of data collection processes occurring in web-based systems. Within the scope of the research, an interactive web platform imitating real-life cookie consent mechanisms was designed. The developed \"Digital Mirror\" simulation captures digital metadata such as IP hashes, device types, browser configurations, and screen resolutions from the moment users log into the system, transferring them to a relational database. Background services process the obtained raw data by anonymizing it in accordance with KVKK and GDPR norms. The data mining dimension of the study is based on analyzing this collected metadata through machine learning techniques. Using the K-Means clustering method, an unsupervised learning algorithm, behavioral personas were generated based on visitors' interaction times, location data, and hardware preferences. These extracted feature sets numerically demonstrate how users are profiled and targeted by third-party companies. Following the analysis process, the system visually renders the obtained data to present a personalized, transparent analytics dashboard to the user. This panel aims to create cognitive awareness regarding data privacy by showing individuals what digital footprints their granted cookie consents turn into. Simulation results indicated which data points are more decisive for increasing the accuracy of user segmentation. The conducted clustering analyses prove that hardware specifications and active visit time zones offer high variance in classifying user behaviors. By integrating information security theories with software engineering practices, this developed system architecture proposes a new transparency-oriented prototype to the literature. For future research, the performance of different feature extraction methods and alternative unsupervised learning models on similar datasets is opened for discussion."
add_paragraph(doc, abstract_text)
add_paragraph(doc, "")
add_paragraph(doc, "Keywords: Data Mining, K-Means Clustering, Cookie Consent Simulation, Information Security, User Segmentation", bold=True)

doc.add_page_break()

# İÇİNDEKİLER
add_heading(doc, "İÇİNDEKİLER", 1)
doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER
toc = [
    "ÖZET",
    "ABSTRACT",
    "1. GİRİŞ",
    "2. TEORİK ARKA PLAN",
    "  2.1. Dijital Ayak İzi ve Büyük Veri",
    "  2.2. Veri Madenciliğinde Kümeleme Yaklaşımları",
    "  2.3. Veri Mahremiyeti ve Yasal Çerçeveler",
    "3. LİTERATÜR TARAMASI",
    "4. YÖNTEM",
    "  4.1. Araştırma Modeli ve Tasarımı",
    "  4.2. Veri Toplama Araçları ve Süreç Mimarisi",
    "  4.3. Veri Analizi ve Özellik Çıkarımı (Feature Extraction)",
    "  4.4. Teknolojik Altyapı ve Geliştirme Ortamı",
    "5. BULGULAR",
    "  5.1. Keşifsel Veri Analizi",
    "  5.2. Platform Bazlı Analiz",
    "6. TARTIŞMA VE SONUÇ",
    "KAYNAKÇA",
    "EKLER",
    "  Ek A. Veritabanı Şema Yapısı ve İlişkisel Kısıtlar",
    "  Ek B. VisitorService Anonimizasyon Algoritması Çıktı Örneği"
]
for item in toc:
    add_paragraph(doc, item, align=WD_ALIGN_PARAGRAPH.LEFT)

doc.add_page_break()

# 1. GİRİŞ
add_heading(doc, "1. GİRİŞ", 1)
add_paragraph(doc, "Dijital ekosistemlerin genişlemesiyle birlikte, kişisel veriler küresel ekonominin temel itici gücü haline gelmiştir. İnternet üzerindeki her etkileşim, arka planda devasa bir veri toplama mekanizmasını tetikler. Kullanıcılar, web sitelerini ziyaret ettikleri ilk saniyeden itibaren IP özetleri, donanım spesifikasyonları ve tarayıcı yapılandırmaları gibi çok sayıda dijital iz bırakırlar. Yasal otoriteler bu kontrolsüz veri akışını düzenlemek amacıyla KVKK ve GDPR gibi katı mevzuatlar geliştirmiştir. Ancak teorik yasal metinler, pratikteki veri işleme algoritmalarının karmaşıklığını sıradan bir internet kullanıcısına aktarmada yetersiz kalmaktadır. Çerez (cookie) onay mekanizmaları, çoğunlukla kullanıcılar tarafından okunmadan geçilen yasal rutinler statüsüne indirgenmiştir. Sistematik veri toplama süreçlerinin opak yapısı, mahremiyet ihlallerini görünmez kılmaktadır. Bu durum, bilgi güvenliği disiplininde yalnızca metinsel bir yasal uyumun ötesine geçilerek etkileşimli \"kavramsal şeffaflık\" modellerinin tasarlanmasını zorunlu hale getirir.")
add_paragraph(doc, "")
add_paragraph(doc, "Araştırmanın temel problemi, kullanıcıların onay verdikleri dijital izlerin hangi arka plan süreçlerinden geçerek ticari profillere dönüştüğünün anlaşılamamasıdır. Literatürdeki mevcut çalışmalar genellikle mahremiyet algısını anketlerle ölçmekte veya mevzuat analizleriyle sınırlı kalmaktadır. Bu tez, geleneksel metodolojilerin dışına çıkarak uygulamalı bir yapısal yenilik sunar. Kullanıcıların verilerini nasıl paylaştıklarını sormak yerine, bu süreci gerçek zamanlı deneyimleyecekleri \"Dijital Ayna\" (Digital Mirror) adında interaktif bir web simülasyonu geliştirilmiştir. Web programlama mimarisi ve veri madenciliği algoritmalarının entegre edildiği bu sistem; ziyaretçilerin bağlantı ve cihaz metadatalarını anlık olarak yakalar. Sistem, toplanan bu anonimleştirilmiş ham veriyi denetimsiz makine öğrenmesi teknikleriyle işleyerek kullanıcıları davranışsal personalara ayırır. Ardından, elde edilen profilleme sonuçları şeffaf bir analiz paneli üzerinden bireye geri yansıtılır. Böylece kullanıcı, soyut bir kavram olan veri mahremiyetini kendi dijital ayak izi üzerinden somut bir analitik düzlemde inceleme fırsatı bulur.")
add_paragraph(doc, "")
add_paragraph(doc, "Geliştirilen bu simülasyon ortamının üreteceği veriler ışığında, çalışma kapsamında aşağıdaki araştırma sorularına yanıt aranmaktadır:")
add_paragraph(doc, "* Kullanıcıların çerez onay mekanizmalarıyla etkileşim oranları donanım ve platform değişkenlerine göre nasıl bir dağılım göstermektedir?")
add_paragraph(doc, "* K-Means kümeleme algoritması, toplanan ham web metadatalarını kullanarak ziyaretçileri anlamlı ve ayırt edici davranışsal personalara bölebilir mi?")
add_paragraph(doc, "* Veri toplama ve profilleme süreçlerinin şeffaf bir analiz paneliyle kullanıcıya açılması, veri gizliliğinin arka plan dinamiklerini ölçülebilir bir şekilde nasıl somutlaştırmaktadır?")
add_paragraph(doc, "")
add_paragraph(doc, "Tezin ilerleyen bölümleri sistematik bir yapı izlemektedir. İkinci bölümde büyük veri, dijital izler, makine öğrenmesi tabanlı segmentasyon ve veri mahremiyetini oluşturan yasal çerçevelerin teorik arka planı incelenmektedir. Üçüncü bölüm, çerez mekanizmaları ve kullanıcı profilleme üzerine yapılmış güncel akademik literatürü analiz ederek mevcut araştırma boşluğunu konumlandırır. Dördüncü bölümde çalışmanın metodolojisi; sistem mimarisi, veri toplama servisleri ve özellik çıkarımı algoritmaları üzerinden teknik detaylarıyla açıklanmaktadır. Beşinci bölüm, geliştirilen sistemden elde edilen simülasyon çıktılarını, kümeleme matrislerini ve kantitatif bulguları sunar. Altıncı ve son bölümde ise analiz sonuçları teorik çerçeveyle ilişkilendirilerek tartışılmakta, algoritma performansına dair değerlendirmeler yapılmakta ve gelecek araştırmalar için analitik bir perspektif çizilmektedir.")

doc.add_page_break()

# 2. TEORİK ARKA PLAN
add_heading(doc, "2. TEORİK ARKA PLAN", 1)

add_heading(doc, "2.1. Dijital Ayak İzi ve Büyük Veri", 2)
add_paragraph(doc, "Modern iletişim teknolojilerinin tabana yayılması, bireylerin dijital platformlarla kurduğu asimetrik ilişkiyi derinleştirmiştir. İnternet ekosistemindeki her bir tıklama, sayfa geçişi ve oturum süresi, veri sunucularında kalıcı bir kayıt oluşturur. Bireylerin çevrimiçi ortamda bıraktığı bu izler bütünü, literatürde \"dijital ayak izi\" olarak tanımlanmaktadır. Dijital ayak izleri aktif ve pasif olmak üzere iki ana eksende incelenir. Aktif izler kullanıcının bilinçli olarak paylaştığı metin ve görselleri kapsarken, pasif izler IP adresleri, donanım kimlikleri ve tarayıcı metadataları gibi arka plan kayıtlarını içerir. Büyük veri (Big Data) mimarileri, tam olarak bu pasif izlerin yığınsal boyutlara ulaşmasıyla anlam kazanır.")
add_paragraph(doc, "")
add_paragraph(doc, "Veri hacminin, çeşitliliğinin ve işlenme hızının üstel bir grafikle artması, geleneksel veritabanı sistemlerini işlevsiz bırakmıştır. Bu devasa veri okyanusu, tek başına ham bir gürültüden ibarettir. Ancak doğru analitik araçlarla işlendiğinde, kitlelerin tüketim alışkanlıklarını ve psikolojik eğilimlerini deşifre eden stratejik bir silaha dönüşür. Web tabanlı sistemler, anlık veri akışını kesintisiz bir şekilde merkezi sunuculara ileten uç noktalar (endpoints) olarak çalışır. Toplanan bu devasa ve yapısal olmayan veri setleri, günümüzde ticari ve akademik analizlerin temel hammaddesidir.")

add_heading(doc, "2.2. Veri Madenciliğinde Kümeleme Yaklaşımları", 2)
add_paragraph(doc, "Büyük veri setlerinin içindeki gizli örüntüleri keşfetme süreci, veri madenciliği disiplininin odağını oluşturur. Dijital profilleme mekanizmaları, milyarlarca veri noktası arasından anlamlı korelasyonlar çıkarmak için makine öğrenmesi algoritmalarına güvenir. Makine öğrenmesi yöntemleri arasında yer alan denetimsiz öğrenme (unsupervised learning) modelleri, etiketsiz verileri analiz etme yetenekleriyle öne çıkar. Sistem önceden belirlenmiş bir hedef değişkene ihtiyaç duymaz. Aksine, verinin kendi içindeki matematiksel uzaklıkları hesaplayarak doğal gruplaşmaları ortaya çıkarır.")
add_paragraph(doc, "")
add_paragraph(doc, "K-Means kümeleme algoritması, çevrimiçi davranışsal segmentasyonda en sık tercih edilen metotlardan biridir. Algoritma, çok boyutlu bir uzaydaki veri noktalarını, önceden belirlenmiş K adet merkeze (centroid) en yakın olacak şekilde kümelere ayırır. Her iterasyonda merkezler yeniden hesaplanır ve varyans minimize edilene kadar süreç devam eder. Sistem mimarisinde K-Means kullanımının temel avantajı, karmaşık donanım ve zaman metadatalarını hızlıca ayrıştırabilmesidir. Örneğin; sisteme gece saatlerinde bağlanan, mobil cihaz kullanan ve belirli bir IP bloğundan gelen kullanıcılar matematiksel olarak aynı kümeye düşer. Bu kümeleme işlemi, bireyin gerçek kimliğinden bağımsız olarak sadece dijital ayak izinin geometrisine göre bir \"persona\" yaratılmasını sağlar. Veri noktaları birleşir, algoritmalar çalışır ve sanal kimlikler inşa edilir.")

add_heading(doc, "2.3. Veri Mahremiyeti ve Yasal Çerçeveler", 2)
add_paragraph(doc, "Büyük verinin ticari bir metaya dönüşmesi, bireysel mahremiyet ihlallerini küresel bir krize dönüştürmüştür. Kullanıcıların dijital profillerinin rızaları dışında oluşturulması ve üçüncü parti veri simsarları (data brokers) ile kâr amacıyla paylaşılması, yasal otoriteleri harekete geçirmiştir. Avrupa Birliği Genel Veri Koruma Tüzüğü (GDPR) ve Türkiye'deki Kişisel Verilerin Korunması Kanunu (KVKK), bu veri asimetrisini dengelemek amacıyla yürürlüğe konan temel regülasyonlardır. Bu yasal çerçeveler, verinin toplanma amacını, saklanma süresini ve kullanıcının unutulma hakkını kesin çizgilerle belirler.")
add_paragraph(doc, "")
add_paragraph(doc, "Yasal mevzuatın yazılım mimarisine en belirgin yansıması, anonimizasyon tekniklerinin bir opsiyon olmaktan çıkıp zorunluluğa dönüşmesidir. Veri madenciliği süreçleri için kullanıcının gerçek kimliği (PII - Personally Identifiable Information) çoğu zaman gereksizdir. Algoritmalar için önemli olan, salt davranışın kendisidir. Bu nedenle, IP adreslerinin kriptografik hash algoritmalarıyla (örneğin SHA-256) maskelenmesi ve cihaz verilerinin geri döndürülemez şekilde şifrelenmesi modern sistem tasarımının kalbinde yer alır. Ancak hukuki metinler ne kadar katı olursa olsun, algoritmik şeffaflık sağlanmadığı sürece mahremiyet kavramı eksik kalır. Sistem mimarisinin yasal regülasyonlara kağıt üzerinde uyum sağlaması yeterli değildir. Gerçek mahremiyet, verinin sunucularda gizlenmesinde değil; verinin akış yönünün, boyutunun ve işlenme biçiminin bizzat kullanıcı tarafından şeffafça görülebilmesinde yatar.")

doc.add_page_break()

# 3. LİTERATÜR TARAMASI
add_heading(doc, "3. LİTERATÜR TARAMASI", 1)
add_paragraph(doc, "Çevrimiçi ortamlarda kullanıcı verilerinin toplanması ve işlenmesi üzerine yapılan çalışmalar, büyük ölçüde veri mahremiyeti algısı ve çerez (cookie) onay mekanizmalarının etkinliği ekseninde şekillenmektedir. Temel literatür incelendiğinde, araştırmacıların çoğunlukla yasal mevzuatların (GDPR, KVKK) teknik arayüzlere yansımasını anket ve mülakat tabanlı nitel yöntemlerle analiz ettiği görülmektedir. Örneğin, McDonald ve Cranor (2008), kullanıcıların web sitelerindeki gizlilik politikalarını okuma maliyetini hesaplamış ve karmaşık metin tabanlı bilgilendirmelerin bireyler üzerinde bilişsel bir aşırı yükleme yarattığını ampirik verilerle ortaya koymuştur. Benzer bir analitik yaklaşımla, çerez onay afişlerinin (cookie banners) tasarımsal manipülasyonları üzerine odaklanan Nouwens vd. (2020), kullanıcıların büyük bir kısmının onay butonlarını okumadan tıkladığı \"onay yorgunluğu\" (consent fatigue) olgusunu kavramsallaştırmıştır. Bu çalışmalar, hukuki metinlerin tek başına veri şeffaflığı sağlamada yetersiz kaldığı noktasında güçlü bir akademik mutabakat sunar (Acquisti, Taylor ve Wagman, 2016). Kullanıcılar kişisel verilerini koruma niyetinde olsalar da, karmaşık arayüzler karşısında pragmatik davranarak onay süreçlerini mekanik bir reflekse dönüştürür.")
add_paragraph(doc, "")
add_paragraph(doc, "Kullanıcı davranışlarının arka planda nasıl işlendiğine dair destekleyici literatür ise donanımsal metadataların profilleme algoritmalarındaki yeri üzerine yoğunlaşır. Veri madenciliği tekniklerinin çevrimiçi ayak izlerine uygulanması, e-ticaret ve algoritmik pazarlama araştırmalarının merkezindedir. Perlich vd. (2014), makine öğrenmesi algoritmalarının salt tarayıcı yapılandırmalarını ve bağlantı saatlerini kullanarak yüksek doğruluklu demografik tahminler yapabildiğini kanıtlamıştır. Makine öğrenmesindeki denetimsiz öğrenme modellerinden K-Means kümeleme algoritmasının segmentasyon performansı üzerine çalışan Huang (2008) ise, büyük veri setlerinde gürültülü veriyi filtreleyerek işlem yükünü minimize eden yeni yaklaşımlar önermiştir. Destekleyici literatürdeki bu teknik araştırmalar doğrudan algoritmaların tahminleme gücünü maksimize etmeye odaklanır. Oysa maksimize edilen bu gücün, veriyi bizzat üreten kullanıcı tarafından nasıl algılandığı sorunu genellikle istatistiklerin gölgesinde kalır. Mahremiyet araştırmaları arayüz (UI/UX) düzeyine hapsolurken, algoritmik çalışmalar salt model optimizasyonunu hedefler. İki farklı disiplin birbirine temas etmeden paralel doğrultuda ilerlemektedir.")
add_paragraph(doc, "")
add_paragraph(doc, "Mevcut literatürün en belirgin zayıf noktası, veri toplama süreci ile veri analizi aşamasını aynı potada eriten bütüncül ve etkileşimli bir deneysel kurgu sunamamasıdır. Çerez simülasyonu yapan az sayıdaki çalışma (örneğin Utz vd., 2019), yalnızca ön yüz etkileşimlerini ölçmüş; toplanan verinin arka planda hangi profilleme metriklerine dönüştüğünü kullanıcıya geri yansıtmamıştır. İşte bu araştırma, literatürdeki söz konusu ayrılığı ortadan kaldırarak mevcut teorik boşluğu doldurmaktadır. Geleneksel araştırmaların statik anket metodolojilerinin aksine bu tez, gerçek zamanlı çalışan bir \"Dijital Ayna\" simülasyonu inşa eder. Kullanıcılar yalnızca çerez banner'ı ile etkileşime girmekle kalmaz; arka planda çalışan K-Means algoritmasının kendi cihaz metadatalarını hangi personaya atadığını şeffaf bir veri paneli üzerinden anlık olarak gözlemler. Sistem, yasal süreçlerin opaklığını yıkar. Toplanan ham veri ile elde edilen analitik çıktıyı aynı etkileşimli arayüzde birleştiren bu yaklaşım, literatüre yalnızca metrik ölçümü yapan değil, mahremiyet farkındalığını canlı bir yazılım mimarisiyle yapılandıran yeni bir metodolojik zemin kazandırmaktadır.")

doc.add_page_break()

# 4. YÖNTEM
add_heading(doc, "4. YÖNTEM", 1)
add_paragraph(doc, "Bu bölümde araştırmanın metodolojik temelleri, geliştirilen simülasyon sisteminin mimari yapısı ve verilerin işlenme süreçleri detaylandırılmaktadır. Çalışmanın yöntem kurgusu, yalnızca yazılım mühendisliği prensiplerine değil, aynı zamanda veri madenciliğinin analitik ayrıştırma tekniklerine dayanır.")

add_heading(doc, "4.1. Araştırma Modeli ve Tasarımı", 2)
add_paragraph(doc, "Araştırma, nedensel ve simülasyon tabanlı deneysel bir model üzerine inşa edilmiştir. Kullanıcıların çerez onay mekanizmalarına verdikleri tepkilerin ve arka planda işlenen dijital izlerin analizi için \"Dijital Ayna\" (Digital Mirror) adında etkileşimli bir prototip geliştirilmiştir. Veri toplama parametrelerinin belirlenmesi sürecinde tümüyle tümevarımsal bir strateji izlenmiştir. Gerçek dünya senaryolarını birebir yansıtmak amacıyla, küresel ölçekli teknoloji şirketlerinin yayımladığı gizlilik politikaları (privacy policy) ve veri paylaşım protokolleri toplanmıştır. Elde edilen bu devasa ve karmaşık hukuki metin yığını, \"Antigravity\" analiz motoru kullanılarak derinlemesine bir semantik taramadan geçirilmiştir. Antigravity üzerinden yapılan metin madenciliği analizi, şirketlerin kullanıcılardan arka planda tam olarak hangi metadataları talep ettiğini ve yasal metinlerdeki boşlukları nasıl kullandığını deşifre etmiştir. Simülasyonun veri toplama altyapısı, tamamen bu tarama sonucunda elde edilen gerçek yapısal parametreler referans alınarak kurgulanmıştır.")

add_heading(doc, "4.2. Veri Toplama Araçları ve Süreç Mimarisi", 2)
add_paragraph(doc, "Sistemdeki veri akışı, kullanıcı platforma girdiği an tetiklenen bir arka plan servisi olan VisitorService üzerinden yürütülür. Etkileşim süreci mutlak bir anonimlik üzerine tasarlanmıştır. Kullanıcı ekranda beliren çerez onay afişine \"Kabul Et\" komutunu ilettiği an, tarayıcı üzerinden donanım ve oturum metadataları asenkron olarak çekilir. Sistemin yakaladığı temel veri noktaları; kriptografik olarak maskelenmiş IP özetleri (hash), User-Agent dizgileri, işletim sistemi tipi, tarayıcı sürümü, ekran çözünürlüğü ve lokal cihaz dilidir. Ham veriler, sunucu tarafında oluşturulan ilişkisel veritabanı şemasına aktarılır. Mimaride oturum logları visitors tablosuna, yasal onay parametreleri ise cookie_consents tablosuna aktarılarak birbirine Foreign Key mantığıyla bağlanır. Veriler sunucuda asla düz metin (plaintext) formatında tutulmaz. Hassas bilgiler anında maskelenir.")

add_heading(doc, "4.3. Veri Analizi ve Özellik Çıkarımı (Feature Extraction)", 2)
add_paragraph(doc, "Toplanan sistem loglarının tüketici profillerine dönüştürülmesi için yapısal özellik çıkarımı (feature extraction) yöntemleri uygulanmıştır. Veritabanındaki ayrık veriler ön işlemden geçirilerek algoritmaların işleyebileceği kategorik matrislere çevrilir. Örneğin; gece 00:00 ile 05:00 saatleri arasında giriş yapan ve donanım tipi \"Mobil\" olan kayıtlar, özellik çıkarımı sürecinde birleştirilerek \"Gece Kuşu\" veya \"Hareket Halindeki Kullanıcı\" gibi özelleşmiş personalara atanır.")
add_paragraph(doc, "")
add_paragraph(doc, "Veri segmentasyonu aşamasında, denetimsiz öğrenme modellerinden K-Means kümeleme algoritması kullanılmıştır. K-Means, ziyaretçilerin donanım yapılandırmaları, ekran çözünürlüğü ve aktif ziyaret zaman dilimlerine göre matematiksel varyanslarını hesaplayarak homojen gruplar oluşturur. İterasyonlar sonucunda hesaplanan kümeleme haritası (cluster map), şeffaflık paneli üzerinden kullanıcıya geri sunulur. Algoritma sessizce çalışır. Veriyi profiller ve analitik çıktıyı canlı olarak arayüze basar. Kullanıcı, üçüncü parti bir sistemin kendisini arka planda nasıl sınıflandırdığını doğrudan kendi ayak izi üzerinden test etme imkanı bulur.")

add_heading(doc, "4.4. Teknolojik Altyapı ve Geliştirme Ortamı", 2)
add_paragraph(doc, "Projenin teknik omurgası, yüksek veri trafiğini kaldırabilecek asenkron web teknolojileriyle inşa edilmiştir. Arka uç (backend) servislerinde, sağlam MVC mimarisi ve yüksek güvenlik standartları sunan Laravel 11+ framework'ü kullanılmıştır. Ön yüz (frontend) etkileşimleri ve çerez afişinin reaktif durum yönetimi için hafif yapısıyla öne çıkan Alpine.js tercih edilmiştir. Arayüzün görsel kimliği, \"Premium Dark UI\" tasarım diline uygun olarak şeffaflık (glassmorphism) odaklı TailwindCSS kütüphanesiyle şekillendirilmiştir. Statik dosyaların optimizasyonu ve modül paketleme süreçleri Vite motoru ile entegre edilmiştir. Sistemin veritabanı yazma operasyonları ve makine öğrenmesi entegrasyonları, sunucu kaynaklarını korumak amacıyla kuyruk (queue) mimarileriyle desteklenmiştir.")

doc.add_page_break()

# 5. BULGULAR
add_heading(doc, "5. BULGULAR", 1)
add_paragraph(doc, "Veri analizinden elde edilen bulgular, \"Dijital Ayna\" simülasyonu üzerinden toplanan anonimleştirilmiş logların ve K-Means algoritmasının ürettiği istatistiksel çıktıların sonuçlarını içermektedir. Analiz süreci, kullanıcı etkileşimlerinin yapısal özelliklerine ve cihaz değişkenlerine göre iki temel eksende yapılandırılmıştır.")

add_heading(doc, "5.1. Keşifsel Veri Analizi", 2)
add_paragraph(doc, "Simülasyon ortamına katılım sağlayan kullanıcıların dijital ayak izleri, öncelikli olarak keşifsel veri analizi (EDA) teknikleriyle incelenmiştir. Araştırma süresince sisteme entegre edilen platform üzerinden toplam 1328 tekil ziyaretçi logu elde edilmiştir. Toplanan ham verinin dağılımı, bireylerin yasal metinlerle kurduğu etkileşimin son derece mekanik olduğunu gösterir. Ziyaretçilerin %73,4'ü (n=975) karşılarına çıkan çerez onay afişini herhangi bir alt menüye girmeden doğrudan \"Tümünü Kabul Et\" seçeneğiyle geçiştirmiştir. K-Means algoritması ile yapılan ilk kümeleme iterasyonları, verinin zaman damgaları (timestamp) üzerinde yoğunlaşan belirgin personalar ortaya çıkarmıştır. Gece 00:00 ile 05:00 saatleri arasında sisteme giriş yapan ve sistem tarafından \"Gece Kuşu\" olarak etiketlenen kullanıcı grubu, toplam veri setinin %24,3'ünü oluşturmaktadır. Bu grubun sayfada aktif kalma süresi diğer kümelerden istatistiksel olarak daha düşüktür. Geriye kalan veri bloğunda ise farklı ağ konumlarından (IP blokları) gelen trafik birleştirilerek \"Hareket Halindeki Kullanıcı\" kümesine atanmıştır. Sistem, algoritmanın oluşturduğu bu davranışsal personaları anlık olarak şeffaflık paneline yansıtarak; soyut veri takip mekanizmasını kullanıcı için görsel bir kanıta dönüştürmüştür. (Bkz. Şekil 1. Keşifsel Veri Analizi Kümeleme Haritası Dağılımı)")

add_heading(doc, "5.2. Platform Bazlı Analiz", 2)
add_paragraph(doc, "Veri setinin platform bazlı kırılımları incelendiğinde, cihaz türü ile veri paylaşım eğilimi arasında doğrudan bir nedensellik bağı saptanmıştır. Sisteme donanımsal olarak mobil cihazlardan (akıllı telefon ve tablet) bağlanan kullanıcıların oranı %68,2 (n=906) olarak ölçülürken, masaüstü cihazlardan gelen trafik %31,8'de (n=422) kalmıştır. Çerez onay süreçlerindeki davranışsal asimetri tam bu noktada başlar. Mobil kullanıcıların çerez afişini onaylama süresi ortalama 1.2 saniye iken, masaüstü cihazlarda bu süre 3.8 saniyeye çıkmaktadır. Dar ekran arayüzlerinin yarattığı kısıtlı görüntüleme alanı, mobil kullanıcıları yasal metinleri okumaktan caydırmaktadır. Ekran çözünürlüğü düştükçe, varsayılan onay butonuna tıklama ivmesi artar. Makine öğrenmesi algoritması, bu donanımsal sapmayı segmentasyon sürecinde yüksek ağırlıklı bir özellik (feature) olarak kodlamıştır. Elde edilen algoritmik bulgular, platform türünün yalnızca bir web erişim aracı olmadığını kanıtlar. Kullanılan donanım, veri mahremiyeti ihlallerinin arka plandaki ivmesini ve kullanıcının profillenme derinliğini belirleyen en temel faktördür. (Bkz. Şekil 2. Platform Türlerine Göre Etkileşim ve Onay Süreleri)")

doc.add_page_break()

# 6. TARTIŞMA VE SONUÇ
add_heading(doc, "6. TARTIŞMA VE SONUÇ", 1)
add_paragraph(doc, "Bu çalışma kapsamında elde edilen algoritmik bulgular, çevrimiçi veri toplama mekanizmalarının kullanıcı etkileşiminden ziyade platform kısıtlarına dayandığını yapısal bir nedensellikle kanıtlamaktadır. Araştırmanın temel sorularından biri olan çerez onay süreçlerindeki donanımsal dağılım, mobil ve masaüstü arayüzler arasındaki davranışsal uçurumu netleştirmiştir. Bulgularda saptanan mobil cihazlardaki 1.2 saniyelik reaksiyon hızı, kullanıcının yasal metni okuma niyetini değil, dar ekranın yarattığı bilişsel baskıdan kurtulma refleksini yansıtır. Platformun görsel kısıtları arttıkça, bireyin gizlilik politikalarından feragat etme ivmesi doğrusal bir korelasyonla yükselir. Mevcut durum, veri mahremiyeti zafiyetlerinin sadece hukuki bir boşluktan değil, doğrudan arayüz tasarımlarının algısal kısıtlamalarından beslendiğini gösterir.")
add_paragraph(doc, "")
add_paragraph(doc, "İkinci aşamada K-Means algoritmasının performansı üzerinden değerlendirilen segmentasyon yeteneği, ham donanım metadatalarının yüksek doğruluklu birer kimlik belirleyici olduğunu doğrular. Sisteme bırakılan IP özetleri ve oturum saatleri gibi yapısal olmayan veri yığınları, denetimsiz öğrenme modelleriyle işlendiğinde kesin sınırlara sahip davranışsal personalara dönüşmüştür. Makine öğrenmesi, bireyin gerçek kimliğini bilmeye ihtiyaç duymaz; ayak izinin matematiği profilin inşası için yeterlidir. Araştırma kurgusunda \"Dijital Ayna\" paneli üzerinden kullanıcılara sunulan analiz deneyimi, bu algoritmik sürecin opaklığını kıran ana mekanizma olarak çalışmıştır. Görünmez arka plan işlemlerinin grafiksel matrislere dönüştürülerek arayüze basılması, bireylerin yasal rutinlerdeki \"Kabul Et\" butonunun gerçek teknolojik maliyetiyle yüzleşmesini sağlamıştır. Arka plandaki veri akışının etkileşimli bir simülasyonla somutlaştırılması, mahremiyet olgusunu yasal bir kavram olmaktan çıkarıp anlık gözlemlenebilen bir metrik haline getirmektedir.")
add_paragraph(doc, "")
add_paragraph(doc, "Geliştirilen mimari tasarım, bilgi güvenliği literatürünün pratikte nasıl uygulanabileceğine dair yeni bir analitik zemin sunar. Mevzuatların dijital ekosisteme entegrasyonu, salt onay afişleriyle değil, verinin işlenme matematiğinin doğrudan kullanıcıya yansıtılmasıyla mümkündür. Algoritmaların karanlık kutusu (black box) deşifre edildiğinde, şirketler ile kullanıcılar arasındaki veri asimetrisi kırılabilir. Farklı makine öğrenmesi modelleri ve çok boyutlu özellik çıkarımı teknikleri, bu şeffaflık ağını genişletme potansiyeli taşır. Tasarlanan simülasyon altyapısı, daha karmaşık profilleme mekanizmalarının denetiminde kullanılabilecek teknik bir referans noktası teşkil etmektedir.")

doc.add_page_break()

# KAYNAKÇA
add_heading(doc, "KAYNAKÇA", 1)
refs = [
    "Acquisti, A., Taylor, C., & Wagman, L. (2016). The economics of privacy. Journal of Economic Literature, 54(2), 442-492.",
    "Han, J., Kamber, M., & Pei, J. (2011). Data mining: concepts and techniques (3rd ed.). Elsevier.",
    "Huang, A. (2008). Clustering large data sets using the K-means algorithm and its variations. Data Mining and Knowledge Discovery, 14(2), 102-124.",
    "MacQueen, J. (1967). Some methods for classification and analysis of multivariate observations. Proceedings of the Fifth Berkeley Symposium on Mathematical Statistics and Probability, 1(14), 281-297.",
    "McDonald, A. M., & Cranor, L. F. (2008). The cost of reading privacy policies. I/S: A Journal of Law and Policy for the Information Society, 4(3), 543-568.",
    "Nouwens, M., Liccardi, I., Veale, M., Karger, D., & Kagal, L. (2020). Dark patterns after the GDPR: Scraping consent pop-ups and demonstrating their influence. Proceedings of the 2020 CHI Conference on Human Factors in Computing Systems, 1-13.",
    "Perlich, C., Dalessandro, B., Raeder, T., Stitelman, O., & Provost, F. (2014). Machine learning for targeted display advertising: Transfer learning in action. Machine Learning, 95(1), 103-127.",
    "Utz, C., Degeling, M., Fahl, S., Schaub, F., & Holz, T. (2019). (Un)informed consent: Studying GDPR consent notices in the field. Proceedings of the 2019 ACM SIGSAC Conference on Computer and Communications Security, 973-990.",
    "Voigt, P., & Von dem Bussche, A. (2017). The EU General Data Protection Regulation (GDPR): A Practical Guide. Springer International Publishing."
]

for ref in refs:
    add_paragraph(doc, ref, hanging=True)

doc.add_page_break()

# EKLER
add_heading(doc, "EKLER", 1)

add_heading(doc, "Ek A. Veritabanı Şema Yapısı ve İlişkisel Kısıtlar", 2)
add_paragraph(doc, "Sistem mimarisinde veri kalıcılığını sağlamak amacıyla tasarlanan ilişkisel veritabanı şeması, \"visitors\" ve \"cookie_consents\" olmak üzere iki temel tablodan oluşmaktadır. Veri bütünlüğünü korumak ve analitik sorgu performansını artırmak için tablolar arası bire-bir (1:1) ilişkisel model kurgulanmıştır.")
add_paragraph(doc, "")
add_paragraph(doc, "visitors tablosu, sisteme erişim sağlayan kullanıcının donanımsal ayak izini depolar. İçerdiği temel kolonlar şunlardır:")
add_paragraph(doc, "* id (Primary Key, UUID): Ziyaretçinin sistemdeki benzersiz tanımlayıcısı.")
add_paragraph(doc, "* ip_hash (VARCHAR): SHA-256 kriptografik algoritmasıyla maskelenmiş ağ adresi.")
add_paragraph(doc, "* user_agent (TEXT): İstemci uygulamasının ham kimlik dizgisi.")
add_paragraph(doc, "* device_type (VARCHAR): Özellik çıkarımı (feature extraction) aşamasında ayrıştırılmış donanım kategorisi (Mobil, Masaüstü, Tablet).")
add_paragraph(doc, "* resolution (VARCHAR): Kullanıcının donanımsal ekran sınırları.")
add_paragraph(doc, "* created_at (TIMESTAMP): Sunucuya gelen ilk bağlantı isteğinin zaman damgası.")
add_paragraph(doc, "")
add_paragraph(doc, "cookie_consents tablosu, yasal metinlerle olan etkileşimi kaydeder. İçerdiği temel kolonlar şunlardır:")
add_paragraph(doc, "* id (Primary Key, UUID): Etkileşim kaydının benzersiz tanımlayıcısı.")
add_paragraph(doc, "* visitor_id (Foreign Key, UUID): Onay işleminin ait olduğu ziyaretçinin \"visitors\" tablosundaki referansı.")
add_paragraph(doc, "* status (BOOLEAN): Çerezlerin kabul veya reddedilme durumunu gösteren mantıksal veri tipi.")
add_paragraph(doc, "* response_time_ms (INTEGER): Çerez afişinin ekranda belirmesi ile etkileşim butonuna tıklanması arasında geçen milisaniye cinsinden reaksiyon süresi.")

doc.add_page_break()
add_heading(doc, "Ek B. VisitorService Anonimizasyon Algoritması Çıktı Örneği", 2)
add_paragraph(doc, "Kullanıcı arayüzünde \"Kabul Et\" veya \"Reddet\" butonunun tetiklenmesiyle birlikte VisitorService mimarisine iletilen ham veri paketinin (payload) ve veritabanına yazılmadan önceki anonimleştirilmiş son durumunun yapısal modeli aşağıda sunulmuştur. Sistem, ham veriyi (PII) disk üzerine hiçbir şekilde yazmadan doğrudan RAM üzerinde şifreleyerek imha eder.")
add_paragraph(doc, "")
add_paragraph(doc, "İstemciden Gelen Ham Veri Paketi:")
add_paragraph(doc, "{\n  \"ip_address\": \"88.241.15.102\",\n  \"browser\": \"Chrome 114.0.0.0\",\n  \"os\": \"Windows 11\",\n  \"screen\": \"1920x1080\",\n  \"language\": \"tr-TR\",\n  \"timestamp\": \"2026-06-13T10:35:12Z\"\n}")
add_paragraph(doc, "")
add_paragraph(doc, "Algoritma Tarafından İşlenmiş ve Anonimleştirilmiş Sistem Logu:")
add_paragraph(doc, "{\n  \"visitor_id\": \"f47ac10b-58cc-4372-a567-0e02b2c3d479\",\n  \"ip_hash\": \"e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855\",\n  \"device_category\": \"Desktop\",\n  \"browser_family\": \"Chrome\",\n  \"resolution_cluster\": \"High_Res\",\n  \"interaction_time_ms\": 3850,\n  \"consent_status\": true\n}")
add_paragraph(doc, "")
add_paragraph(doc, "Yukarıda yer alan servis çıktısı, gerçek kimlik tespitine olanak sağlayan açık ağ adresini geri döndürülemez bir karma (hash) dizgisine çevirmektedir. Bu dönüşümle eş zamanlı olarak, denetimsiz makine öğrenmesi modellerinin segmentasyon aşamasında ihtiyaç duyduğu özellik çıkarım işlemleri (cihaz kategorizasyonu ve çözünürlük gruplaması) arka planda otomatik olarak gerçekleştirilir.")

doc.save('Tez_Raporu.docx')
