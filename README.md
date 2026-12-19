# SawitNusa

Aplikasi Laravel 12 untuk tim kebun. Pemilik mendaftarkan kebun dan membagikan kode dari halaman Profil. Anggota mendaftar dengan kode tersebut. Setiap kebun memiliki daftar tugas dan tiket sendiri. Muat ulang untuk melihat catatan terbaru dari rekan kerja.

## Lokal di Laragon

Gunakan PHP 8.2 atau lebih baru, Composer dan PDO SQLite. Jalankan perintah berikut di PowerShell dari folder proyek pada instalasi baru.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate
php artisan serve
```

Gunakan direktori public sebagai document root. Pada Vercel gunakan PostgreSQL, APP_KEY khusus produksi, DB_CONNECTION=pgsql, DATABASE_URL_UNPOOLED dari integrasi Neon, DB_SSLMODE=require, SESSION_DRIVER=database, CACHE_STORE=database, SESSION_SECURE_COOKIE=true dan APP_DEBUG=false. Jalankan migrasi sebelum menerima pendaftaran.

Catatan panen, tiket, keanggotaan, tugas, dan CSV memakai database. Referensi blok, berat rata-rata janjang, kendaraan, peta, cuaca dan audit merupakan contoh. Tonase adalah estimasi buah matang, dengan brondolan dicatat terpisah. Waktu pencatatan mengikuti WIB.