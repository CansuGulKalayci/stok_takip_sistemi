# Stok Takip Sistemi (PHP & MySQL)

Giriş sistemi olan, ürün ekleme / listeleme / güncelleme / silme (CRUD) yapılan basit yönetim paneli.

## Özellikler
- Oturum (session) tabanlı giriş / çıkış
- Şifreler `password_hash` / `password_verify` ile saklanır
- PDO + prepared statements (SQL Injection koruması)
- Ürün arama, kritik stok uyarısı, özet kartları
- Bootstrap 5 ile responsive arayüz

## Kurulum
1. XAMPP'i kurup Apache ve MySQL'i başlatın.
2. Bu klasörü `C:\xampp\htdocs\stok-takip` içine kopyalayın.
3. `http://localhost/phpmyadmin` → **İçe Aktar** → `database.sql` dosyasını seçin.
4. `http://localhost/stok-takip/login.php` adresini açın.

**Giriş:** `admin` / `admin123`

## Teknolojiler
PHP 8, MySQL, PDO, HTML5, CSS3, Bootstrap 5


## Ekran Görüntüleri
![Giriş](giris.png)
![Liste](liste.png)
![Form](form.png)
