# Bilet Satın Alma Platformu

Otobüs bileti satın alma platformu - PHP & SQLite

## Kurulum

### Docker ile Kurulum (Önerilen)

1. Docker ve Docker Compose'un yüklü olduğundan emin olun
2. Proje dizininde terminali açın ve şu komutu çalıştırın:
   ```bash
   docker-compose up -d
   ```
3. Tarayıcıda `http://localhost:8080/config/init_db.php` adresine gidin (veritabanı oluşturulacak)
4. Ana sayfaya gidin: `http://localhost:8080/`

### XAMPP ile Kurulum

1. XAMPP'ı başlatın ve Apache'yi çalıştırın
2. Tarayıcıda `http://localhost/bilet-satin-alma/config/init_db.php` adresine gidin (veritabanı oluşturulacak)
3. Ana sayfaya gidin: `http://localhost/bilet-satin-alma/`

## Test Hesapları

- **Admin:** admin / admin123

## Özellikler

- ✅ Kullanıcı kayıt/giriş sistemi
- ✅ Sefer arama ve listeleme
- ✅ Bilet satın alma (koltuk seçimi)
- ✅ Kupon sistemi
- ✅ Bilet iptal (1 saat kuralı)
- ✅ PDF bilet indirme
- ✅ Admin paneli (firma, firma admin, kupon yönetimi)
- ✅ Firma admin paneli (sefer, kupon yönetimi)
- ✅ Rol tabanlı yetkilendirme

## Teknolojiler

- PHP 7+
- SQLite
- Bootstrap 5
- HTML/CSS/JavaScript

## Kullanıcı Rolleri

1. **Ziyaretçi:** Sefer arama/görüntüleme
2. **User:** Bilet alma/iptal, profil yönetimi
3. **Firma Admin:** Sefer ve kupon yönetimi
4. **Admin:** Tüm sistem yönetimi
