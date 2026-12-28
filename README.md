# Website Resmi Desa & Direktori UMKM (Laravel + Filament)

Portal informasi desa dan direktori UMKM warga berbasis **Laravel 10** dan **Filament v3** berbahasa Indonesia, dirancang ringan, aman, serta responsif untuk pengguna ponsel.

## Fitur Utama

### Halaman Publik
- **Beranda (`/`)**: Banner foto desa, pencarian UMKM langsung dari halaman utama, sambutan Kepala Desa, angka/statistik desa, potensi desa, UMKM pilihan, berita terbaru, dan galeri singkat.
- **Profil Desa (`/profil`)**: Gambaran umum desa, visi & misi, jam layanan, statistik wilayah, serta galeri foto dokumentasi desa.
- **Pemerintah Desa (`/pemerintah-desa`)**: Susunan perangkat desa terurut berdasarkan kolom `urutan`.
- **Potensi Desa (`/potensi-desa`)**: Daftar sektor unggulan dan kekayaan lokal desa.
- **Direktori UMKM (`/umkm`)**: Pencarian usaha/produk, filter kategori, kisaran harga, dan tombol **WhatsApp langsung** ke pemilik usaha.
- **Berita & Kegiatan (`/berita`)**: Daftar publikasi desa dengan pencarian, paginasi, dan halaman detail (`/berita/{slug}`).
- **Lokasi (`/lokasi`)**: Alamat kantor desa, jam layanan, dan tombol **Google Maps**.
- **Kontak (`/kontak`)**: Informasi saluran resmi serta formulir pesan tervalidasi yang langsung menyiapkan pesan WhatsApp ke nomor resmi desa.

### Panel Admin (`/admin`)
- Bahasa Indonesia untuk navigasi, formulir, tabel, dan pesan validasi.
- CRUD untuk semua tabel: `settings`, `officials`, `potentials`, `umkm`, `posts`, `galleries`, dan `users`.
- **Upload Foto Aman & Kompresi Otomatis**: Validasi format (`JPG`, `PNG`, `WebP`), batas maksimal **2 MB**, rotasi EXIF otomatis, resize proporsional, dan konversi otomatis ke format **WebP** ringan.
- **2 Peran Pengelola**:
  - `admin` (**Administrator**): Akses penuh ke seluruh tabel termasuk Pengaturan Desa, penghapusan Perangkat Desa, serta Manajemen Pengguna & Peran.
  - `editor` (**Editor**): Mengelola konten harian (Berita/Kegiatan, UMKM, Potensi Desa, Galeri, serta tambah/ubah Perangkat Desa) tanpa akses ke Manajemen Pengguna maupun pengubahan Pengaturan Desa.

### Keamanan
- **Tanpa akun bawaan** pada seeder (`DatabaseSeeder`).
- Pembuatan akun admin/editor dilakukan melalui perintah Artisan dengan validasi kata sandi kuat (minimal 12 karakter, huruf besar, huruf kecil, angka, dan simbol).
- Sanitasi HTML pada isi berita menggunakan `symfony/html-sanitizer` untuk mencegah serangan XSS.
- Validasi form publik & admin dengan rate limiting pada form kontak.
- Header keamanan HTTP (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`).
- `APP_DEBUG=false` sebagai bawaan produksi pada `.env` dan `.env.example`, serta `.env` dikecualikan di `.gitignore`.

## Instalasi & Menjalankan Proyek

1. **Siapkan dependensi PHP & frontend**:
   ```bash
   composer install
   npm install
   npm run build
   ```
2. **Konfigurasi `.env`**:
   Salin `.env.example` menjadi `.env` (jika belum ada), lalu atur koneksi database MySQL (misal Laragon `proker_kkn`, `root`, tanpa password) dan jalankan:
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```
3. **Migrasi & Isi Data Contoh `[CONTOH]`**:
   ```bash
   php artisan migrate --seed
   ```
   Semua data awal ditandai `[CONTOH]` agar mudah ditemukan dan diganti melalui panel admin.
4. **Buat Akun Admin Pertama** *(wajib karena tidak ada akun bawaan)*:
   ```bash
   php artisan desa:buat-admin
   ```
   Anda juga dapat membuat akun langsung melalui opsi CLI:
   ```bash
   php artisan desa:buat-admin --name="Sekretaris Desa" --email="admin@desa.id" --role=admin
   ```
5. **Buka Website & Panel Admin**:
   - Website Publik: `http://localhost/.../` atau `php artisan serve`
   - Panel Admin: `/admin`

## Pengaturan Produksi
Pastikan pada berkas `.env` di server produksi:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `LOG_LEVEL=warning`
- Berkas `.env` **tidak pernah** dimasukkan ke repositori Git.

## Pengujian Otomatis
Jalankan seluruh test suite PHPUnit:
```bash
php -d extension=pdo_sqlite -d extension=sqlite3 artisan test
```

Kontributor: amiliahesty
