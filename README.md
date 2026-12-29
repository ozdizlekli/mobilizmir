# MOBİLİZMİR — Mobil Araç Bakım Sitesi

![WordPress](https://img.shields.io/badge/WordPress-Custom%20Theme-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)

İzmir'de adrese teslim mobil araç bakım hizmetleri için tasarladığım kurumsal web sitesi. **Astra çocuk teması (child theme)** üzerinde, sıfırdan yazdığım PHP şablonları, CSS ve JavaScript ile hazırlandı. Siyah-altın bir "premium" görünümü ve arka planda oynayan video temelli sinematik bir giriş var.

<p align="center">
  <img src="docs/mobilizmir-giris.gif" alt="MOBİLİZMİR giriş animasyonu" width="400">
  <br>
  <sub><b>Sinematik giriş</b>: video arka plan ve menü</sub>
</p>

<br>

<p align="center">
  <img src="docs/mobilizmir-hero.gif" alt="MOBİLİZMİR ana sayfa hero bölümü" width="400">
  <br>
  <sub><b>Ana sayfa hero bölümü</b>: başlık, istatistikler ve hizmet kartları</sub>
</p>

## Özellikler

- **Tasarım:** Siyah (`#0A0A0A`) zemin, altın (`#D4AF37`) vurgular, Montserrat ve Inter yazı tipleri, duyarlı (responsive) header ve kart düzenleri
- **Sinematik giriş ve hero:** Video arka plan, scroll ile ilerleyen hizmet hikâyesi, hizmet vitrini (görsel kapaklı kart ızgarası)
- **Hizmet seçici:** Ziyaretçi araç tipini ve ihtiyacını seçer, seçime göre hazırlanmış WhatsApp mesajı oluşur (`front-page.js`)
- **WhatsApp ile iletişim:** Sabit WhatsApp butonu ve sayfa içi randevu bağlantıları
- **SEO:** `LocalBusiness` (AutoRepair) schema.org işaretlemesi
- **Docker ile kurulum:** WordPress + MariaDB tek komutla ayağa kalkar

## Kullanılan teknolojiler

WordPress (Astra child theme) · PHP · CSS · JavaScript · MariaDB · Docker Compose

## Proje yapısı

```text
.
├── docker-compose.yml          # WordPress + MariaDB
├── database_dump.sql           # Demo içerik (sayfalar, ayarlar)
├── .env.example                # İsteğe bağlı: WhatsApp numarası
├── assets/                     # Logo ve favicon
└── wordpress/wp-content/
    ├── themes/astra-child/     # Özel tema (header, footer, front-page, style, js, görseller)
    └── uploads/                # Logo ve favicon yüklemeleri
```

WordPress çekirdeği, eklentiler ve ana tema depoya dahil değildir (`.gitignore`); Docker imajı çekirdeği kurar.

## Yerelde çalıştırma

Gereksinim: Docker Desktop.

```bash
git clone https://github.com/ozdizlekli/mobilizmir.git
cd mobilizmir
docker compose up -d
```

Yaklaşık 30 saniye bekleyin, sonra demo veritabanını yükleyin:

```bash
docker compose exec -T db mariadb -uwordpress -pwordpress_password wordpress < database_dump.sql
```

Site: <http://localhost:8000>

Veritabanı bilgileri yalnızca yerel geliştirme içindir. Canlı ortamda mutlaka değiştirilmelidir.

### WhatsApp numarası (isteğe bağlı)

Telefon numarası koda veya depoya yazılmaz. Butonların çalışması için numarayı ülke koduyla ve boşluksuz olarak bir `.env` dosyasına yazın:

```bash
cp .env.example .env
# .env içinde: MOBILIZMIR_WHATSAPP=90XXXXXXXXXX
docker compose up -d
```

`.env` dosyası Git'e eklenmez. Numara girilmezse WhatsApp butonları boş bağlantıya gider.

### Sıfırdan başlamak

```bash
docker compose down -v   # veritabanı hacmini de siler
```

## Bilinen sınırlar

- **Demo içerik:** `database_dump.sql` yerel demo verisidir. İçindeki sayfa bağlantılarında numara yerine yer tutucu (`90XXXXXXXXXX`) vardır, bu bağlantılar çalışmaz.
- **Eklentiler yüklü gelmez:** Veritabanında SEO ve form eklentileri tanımlıdır, ancak eklentiler depoda yoktur. İletişim formu yerelde çalışmayabilir.
- **Canlıya hazır değildir:** Yönetici hesabı, HTTPS, yedekleme ve önbellek ayarları yapılmadı.
- **Test:** Otomatik test yok; yerelde tarayıcıda elle denendi.

## Neler öğrendim

- WordPress'te child theme mantığı ve şablon hiyerarşisi (`front-page.php`, `header.php`, `footer.php`)
- Docker Compose ile WordPress + MariaDB geliştirme ortamı ve veritabanı dökümü ile içerik taşıma
- Gizli/kişisel bilginin koddan ayrılması (ortam değişkeni)
- Video arka planlı, performansa dikkat eden bir ön yüz tasarımı

## İletişim

Proje sahibi: [@ozdizlekli](https://github.com/ozdizlekli)
