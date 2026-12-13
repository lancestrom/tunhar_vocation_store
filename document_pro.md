# Panduan Deployment Production

Dokumen ini menjelaskan deployment aplikasi CodeIgniter 3.1.13 ini ke VPS
Ubuntu 22.04 dengan Apache2, PHP 7.4, dan MariaDB.

> **Peringatan keamanan:** PHP 7.4 sudah tidak menerima pembaruan keamanan.
> Ubuntu 22.04 menyediakan PHP 8.1 dari repositori resminya, bukan PHP 7.4.
> Langkah di bawah memasang PHP 7.4 dari PPA pihak ketiga, bukan dari Ubuntu.
> Gunakan hanya jika PHP 7.4 merupakan persyaratan aplikasi; terima risiko
> pemeliharaan repositori tersebut secara sadar, batasi akses server, dan
> rencanakan upgrade ke versi PHP yang masih didukung. Pilihan paling aman
> adalah menggunakan versi PHP yang didukung oleh OS dan aplikasi.

Ganti nilai contoh seperti `example.com`, `deploy`, dan lokasi repository
dengan nilai milik deployment Anda. Jangan menyimpan password production di
repository.

## 1. Persiapan server

Pasang Apache2, MariaDB, dan alat untuk menambahkan PPA:

```bash
sudo apt update
sudo apt install -y software-properties-common ca-certificates
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
```

Setelah memastikan PPA tersebut dapat digunakan di server Anda, pasang PHP 7.4
beserta modul Apache dan ekstensi yang umum dibutuhkan CodeIgniter:

```bash
sudo apt install -y apache2 mariadb-server \
  php7.4 libapache2-mod-php7.4 php7.4-mysql php7.4-mbstring \
  php7.4-curl php7.4-xml php7.4-zip php7.4-gd
sudo a2enmod rewrite headers
sudo systemctl enable --now apache2 mariadb
php -v
php -m
sudo apache2ctl -M | grep php
```

Pastikan versi PHP CLI adalah 7.4, modul `mysqli` tercantum, dan Apache memuat
modul PHP 7.4. PHP 7.4 tidak berasal dari repositori resmi Ubuntu 22.04.
Jangan menambahkan PPA ke server production sebelum meninjau pemilik, sumber
paket, kebijakan pembaruan, dan dampaknya terhadap dukungan sistem operasi.

## 2. Siapkan database MariaDB

Jalankan hardening dasar MariaDB, kemudian buat database dan akun aplikasi
khusus (jangan gunakan akun `root` dari aplikasi):

```bash
sudo mariadb-secure-installation
sudo mariadb
```

Di prompt MariaDB:

```sql
CREATE DATABASE tunhar_vocation_store
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
CREATE USER 'tunhar_app'@'localhost' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
GRANT SELECT, INSERT, UPDATE, DELETE
  ON tunhar_vocation_store.* TO 'tunhar_app'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Ganti password contoh sebelum menjalankan perintah. Akun aplikasi hanya
mendapat hak baca/tulis data. Jalankan impor schema dan perubahan struktur
tabel menggunakan akun administrasi database, bukan dengan akun runtime ini.

Repository tidak menyertakan instruksi atau dump database pada konfigurasi
yang diperiksa. Siapkan dump/schema yang benar dari pemilik aplikasi atau
lingkungan sumber sebelum melanjutkan. Bila tersedia sebagai `database.sql`,
impor dengan:

```bash
sudo mariadb tunhar_vocation_store < database.sql
```

Sebelum memperbarui aplikasi yang sudah berjalan, tambahkan kolom kuantitas
pada tabel transaksi menggunakan akun administrasi database:

```bash
sudo mariadb tunhar_vocation_store \
  < database/migrations/20261213_add_transaksi_kuantitas.sql
```

Jalankan perubahan ini satu kali sebelum memasang kode aplikasi yang
menggunakan kolom `transaksi.kuantitas`.

## 3. Pasang kode aplikasi

Buat direktori aplikasi dan ambil versi kode yang sudah disetujui untuk rilis.
Contoh berikut menganggap Git tersedia dan URL repository diganti dengan URL
yang benar:

```bash
sudo mkdir -p /var/www
sudo git clone <URL_REPOSITORY> /var/www/tunhar_vocation_store
```

Jika kode dipindahkan dari mesin lain, salin seluruh kebutuhan aplikasi,
termasuk direktori `system`, `application`, `assets` (jika dipakai), dan
`index.php`. Pastikan direktori `.git` tidak dapat diakses melalui web; lebih
baik deploy artifact tanpa metadata Git.

Atur pemilik dan izin agar Apache dapat membaca aplikasi, tetapi hanya dapat
menulis ke direktori log dan cache:

```bash
sudo chown -R deploy:www-data /var/www/tunhar_vocation_store
sudo find /var/www/tunhar_vocation_store -type d -exec chmod 750 {} \;
sudo find /var/www/tunhar_vocation_store -type f -exec chmod 640 {} \;
sudo chmod 770 /var/www/tunhar_vocation_store/application/logs
sudo chmod 770 /var/www/tunhar_vocation_store/application/cache
```

Ganti `deploy` dengan akun deployment yang ada di server. Jangan membuat
seluruh project dapat ditulis oleh user Apache. Jika aplikasi memakai direktori
upload, berikan izin tulis hanya pada direktori tersebut dan validasi tipe
serta nama file upload di aplikasi.

## 4. Konfigurasi CodeIgniter untuk production

Edit `application/config/config.php` pada server:

- Tetapkan `$config['base_url']` ke URL production yang tetap, termasuk
  trailing slash, misalnya `https://example.com/`. Jangan gunakan deteksi host
  otomatis di production.
- Pertahankan `$config['index_page'] = '';` agar URL bersih memakai
  `mod_rewrite`.
- Periksa konfigurasi cookie/session dan gunakan HTTPS. Tandai cookie sebagai
  `secure` jika seluruh situs sudah memakai HTTPS.

Edit `application/config/database.php` pada server dan sesuaikan koneksi
default dengan akun MariaDB yang dibuat di atas:

```php
'hostname' => 'localhost',
'username' => 'tunhar_app',
'password' => 'PASSWORD_DATABASE_PRODUCTION',
'database' => 'tunhar_vocation_store',
'dbdriver' => 'mysqli',
'char_set' => 'utf8mb4',
'dbcollat' => 'utf8mb4_unicode_ci',
'db_debug' => (ENVIRONMENT !== 'production'),
'save_queries' => FALSE
```

Simpan password hanya pada server dengan izin file terbatas. Jangan commit
perubahan berisi kredensial. Pastikan konfigurasi collation sesuai dengan
versi MariaDB dan schema yang diimpor.

Atur environment aplikasi menjadi `production` pada salinan production
`index.php`. Pada kode ini, environment ditentukan di bagian atas file:

```php
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
```

Untuk production, ubah fallback `development` menjadi `production` pada
salinan yang di-deploy, atau atur `CI_ENV=production` di konfigurasi Apache dan
verifikasi nilai tersebut benar-benar diterima PHP. Jangan biarkan fallback
tetap `development` pada server live; mode development dapat menampilkan
detail error kepada pengunjung. Simpan perubahan deployment ini di luar commit
kode umum, atau kelola sebagai konfigurasi khusus deployment.

## 5. Konfigurasi Apache VirtualHost

Buat `/etc/apache2/sites-available/tunhar-vocation-store.conf`:

```apache
<VirtualHost *:80>
    ServerName example.com
    ServerAlias www.example.com
    DocumentRoot /var/www/tunhar_vocation_store

    <Directory /var/www/tunhar_vocation_store>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    <Directory /var/www/tunhar_vocation_store/application>
        Require all denied
    </Directory>

    <Directory /var/www/tunhar_vocation_store/system>
        Require all denied
    </Directory>

    <Directory /var/www/tunhar_vocation_store/.git>
        Require all denied
    </Directory>

    <FilesMatch "^(?:\.|document_pro\.md$|composer\.(?:json|lock)$|readme\.rst$|license\.txt$)">
        Require all denied
    </FilesMatch>

    ErrorLog ${APACHE_LOG_DIR}/tunhar-vocation-store-error.log
    CustomLog ${APACHE_LOG_DIR}/tunhar-vocation-store-access.log combined
</VirtualHost>
```

Ganti domain sesuai DNS server. Aturan `application` dan `system` menolak
akses web langsung ke direktori internal CodeIgniter; aplikasi tetap
mengakses file tersebut dari PHP. File `.htaccess` di root aplikasi
membutuhkan `AllowOverride All` agar URL rewrite bekerja.

Aktifkan situs, validasi konfigurasi, lalu reload Apache:

```bash
sudo a2dissite 000-default.conf
sudo a2ensite tunhar-vocation-store.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

Hasil `apache2ctl configtest` harus `Syntax OK`. Pastikan DNS domain mengarah
ke server dan aktifkan HTTPS menggunakan sertifikat TLS yang dikelola dengan
baik sebelum mengirim kredensial atau data pengguna. Setelah HTTPS aktif,
redirect HTTP ke HTTPS dan aktifkan konfigurasi VirtualHost port 443.

## 6. Pemeriksaan sebelum go-live

- Buka domain dan pastikan halaman utama serta URL tanpa `index.php` dapat
  diakses.
- Uji fitur aplikasi yang membaca/menulis MariaDB, login, dan upload bila
  digunakan.
- Pastikan `ENVIRONMENT` production dan error tidak ditampilkan ke pengguna.
- Periksa log aplikasi di `application/logs/` dan log Apache di
  `/var/log/apache2/`.
- Pastikan direktori `application` dan `system` menghasilkan respons
  terlarang bila diminta langsung melalui browser.
- Pastikan repository, file konfigurasi, dump database, dan file tersembunyi
  tidak dapat diunduh melalui web.
- Siapkan backup database dan file yang diunggah, serta uji prosedur pemulihan.

Untuk melihat status layanan dan error terbaru:

```bash
sudo systemctl status apache2 mariadb
sudo tail -n 100 /var/log/apache2/tunhar-vocation-store-error.log
```
