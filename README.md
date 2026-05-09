# Döviz Pro

Döviz, Altın ve Kripto para piyasalarını canlı takip edebileceğiniz, detaylı grafikler, çevirici araçları ve gelişmiş API desteği sunan profesyonel bir finans platformu. Modern teknolojilerle geliştirilmiş, hem son kullanıcı hem de geliştirici dostu bir yapı sunar.

## 🌟 Yazılım Özellikleri

Döviz Pro, ihtiyaç duyulan tüm finansal araçları ve yönetim gereksinimlerini bünyesinde barındırır:

- **Canlı Piyasa Verileri:** Döviz kurları, altın türleri ve kripto para birimleri için anlık fiyat takibi (`/doviz`, `/altin`, `/kripto`).
- **Gelişmiş Çevirici:** Tekli döviz/altın çevirici ve birden fazla para birimi arasında aynı anda hesaplama yapabilen Çoklu Çevirici (`/cevirici`, `/coklu-ceviri`).
- **Kapsamlı REST API ve Dokümantasyon:** Geliştiriciler için API Key ile korunan (`v1`) veri servisleri. İstek limitlerini ve erişimi yönetebildiğiniz, kullanıcı profilinden API Key oluşturulabilen yapı. Sisteme entegre API Dokümantasyon sayfası (`/api-dokumantasyon`).
- **Gelişmiş Yönetim Paneli (Admin):** 
  - **Sistem Ayarları:** Genel ayarlar ve Demo Modu yönetimi.
  - **Kullanıcı ve Güvenlik:** Kullanıcı yönetimi ve IP Ban (Engelleme) sistemi.
  - **API Yönetimi:** Kullanıcıların API limitlerini ve izinlerini yönetme.
  - **Reklam Alanları (AdSlot):** Site içi reklam yerleşimlerinin dinamik yönetimi.
  - **Statik Sayfa Yönetimi:** Hakkımızda, Gizlilik Sözleşmesi gibi sayfaları panelden düzenleyebilme.
  - **Manuel Veri Güncelleme:** Gerektiğinde piyasa verilerini panel üzerinden tetikleme (`market:fetch`).
- **Çoklu Dil Desteği:** Sisteme entegre locale geçiş altyapısı.
- **Otomatik Kurulum (Installer):** Sunucuya atıldığı gibi çalışan, komut satırı gerektirmeyen görsel kurulum sihirbazı.
- **Modern Teknoloji Yığını:** Laravel 12, PHP 8.2, Tailwind CSS (v4), Vite, Alpine.js.

---

## 🚀 Otomatik Kurulum Rehberi

Projeyi sunucunuzda yayınlamak oldukça kolaydır. Manuel konsol komutlarıyla uğraşmadan, yerleşik kurulum asistanı sayesinde sistemi dakikalar içinde aktif edebilirsiniz.

### 1. Sunucu Gereksinimleri
- **PHP:** 8.2 veya üzeri.
- **Veritabanı:** MySQL 8+ veya MariaDB 10.5+.
- **Web Sunucusu:** Apache, Nginx vb. (URL Rewrite destekli).
- **PHP Eklentileri:** `pdo_mysql`, `mbstring`, `openssl`, `curl`, `json`, `ctype`, `fileinfo`, `tokenizer`, `xml`, `bcmath`.
- Domain kök dizini (Document Root) olarak mutlaka projenin **`public`** klasörü gösterilmelidir.

### 2. Dosya Yükleme ve İzinler
1. Proje dosyalarını sunucunuza (ZIP ile veya FTP üzerinden) yükleyin.
2. `storage` ve `bootstrap/cache` dizinlerine **yazma izni** (775 veya 777) verin.
3. Tarayıcınızdan site adresinize (örneğin: `https://domain.com`) giriş yapın.

### 3. Otomatik Kurulum Asistanı (`/install`)
Eğer sistemin veritabanı yapılandırması henüz yapılmadıysa, ana sayfaya girdiğinizde sistem sizi **otomatik olarak** `/install` sayfasına yönlendirecektir.
- Kurulum ekranındaki formu doldurun: *Site Adı, Site URL ve Veritabanı Bilgileri (Host, DB Adı, Kullanıcı Adı, Şifre).*
- Kurulum yöntemi olarak **"Boş Kurulum (Migrate + Seed)"** veya elinizde yedek varsa **"SQL Import"** seçeneğini seçin.
- Onayladıktan sonra sistem `.env` dosyasını oluşturacak, uygulama anahtarını (APP_KEY) üretecek, tabloları kuracak ve demo hesapları ayarlayacaktır.
- İşlem bittikten sonra güvenliğiniz için `storage/app/installed.lock` dosyası otomatik oluşturulur ve kurulum ekranı tamamen kilitlenir.

### 4. Cron (Zamanlanmış Görev) Ayarları - ÖNEMLİ
Piyasa verilerinin, kurların ve grafiklerin güncel kalması için sunucunuza `cron` eklemeniz **zorunludur**.

**Önerilen (Laravel Scheduler - Her Dakika):**
Cpanel / Plesk vb. panelinizden cron bölümüne girin ve her dakika (`* * * * *`) çalışacak şekilde şu komutu ekleyin:
```bash
/usr/bin/php /home/KULLANICI_ADI/public_html/artisan schedule:run >> /dev/null 2>&1
```

**Alternatif (Sadece Saatlik Veri Çekme - Her Saat Başı):**
```bash
/usr/bin/php /home/KULLANICI_ADI/public_html/artisan market:fetch >> /dev/null 2>&1
```
*(Not: `php` komutunun tam yolu `/usr/local/bin/php` vb. olarak sunucunuza göre değişiklik gösterebilir.)*

---

## 🔐 Varsayılan Hesaplar

Sistem kurulumdan sonra aşağıdaki varsayılan kullanıcıları sizin için hazır eder:

| Yetki | E-posta | Şifre |
| :--- | :--- | :--- |
| **Yönetici (Admin)** | `admin@dovizpro.local` | `Admin12345!` |
| **Normal Kullanıcı** | `user@dovizpro.local` | `User12345!` |

> **Uyarı:** Sistemi canlı (production) ortama aldıktan sonra lütfen yönetim paneline girerek şifreleri derhal değiştirin.

---

## 💡 Geliştiriciler İçin Notlar

- API uç noktaları `/api/v1/` prefix'i üzerinden çalışır. İstek yaparken Header kısmında `Authorization: Bearer SIZIN_API_KEY_INIZ` gönderilmelidir.
- Yönetim paneli rotası: `/admin/dashboard`
- Kurulum asistanını sıfırlamak isterseniz, FTP üzerinden `storage/app/installed.lock` dosyasını silmeniz yeterlidir.
- Yeni bağımlılıklar eklemek için projenin kurulu olduğu dizinde `composer install` ve `npm install && npm run build` komutlarını kullanabilirsiniz.

---

## 📄 License & Terms of Use

**Copyright (c) 2026 Berkay Kara**

**All rights reserved.**

This software and its source code are publicly available for viewing, learning, and personal or internal project use only.

**You may:**
- View, download, and use this source code for personal or internal non-commercial purposes.
- Modify the source code for your own personal or internal use.

**You may not:**
- Sell, resell, license, sublicense, rent, lease, distribute, or commercially exploit this software or any modified version of it.
- Publish this software or modified versions as your own product.
- Remove copyright notices or claim ownership of this software.
- Use the project name, brand, logo, or related assets without permission.

Commercial use, resale, redistribution, SaaS usage, marketplace listing, paid installation, paid customization, or selling this software as part of another product is strictly prohibited without prior written permission from the copyright holder.

All rights, ownership, and intellectual property rights remain with Berkay Kara.

For commercial licensing or permission requests, contact:
berrkkra@gmail.com
