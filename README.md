# Portal Paguyuban Purna Nindya Karya

Website resmi dan ruang pengelola (panel admin) untuk **Paguyuban Purna Bakti PT Nindya Karya**. Dibangun menggunakan **Laravel 13**, **Inertia.js**, **Vue 3**, **Tailwind CSS v3**, **Spatie Laravel Permission**, dan **PostgreSQL**.

---

## Fitur Utama

### Portal Publik
- **Beranda**: Hero dinamis (dapat diubah dari panel admin), sorotan berita terbaru, program kerja, dan sebaran anggota per wilayah.
- **Tentang Kami**: Profil paguyuban, filosofi, program kerja, struktur organisasi (inti, tim eksekutif, koordinator wilayah, bidang, dewan), dan informasi keanggotaan.
- **Berita & Detail Berita**: Daftar berita dengan filter kategori/wilayah/pencarian, halaman detail lengkap dengan meta Open Graph untuk pratinjau WhatsApp/media sosial.
- **Galeri & Detail Album**: Dokumentasi foto kegiatan per tahun dan kategori.
- **Informasi & Unduhan Dokumen**: Pusat unduhan dokumen organisasi yang dapat dicari dan difilter per kategori.
- **Direktori Anggota Publik**: Daftar anggota aktif yang ditandai tampil di situs.
- **Kontak & Pencarian Global**: Tautan cepat WhatsApp sekretariat per keperluan, informasi telepon/alamat/jam layanan, serta pencarian lintas konten (`/cari`).

### Ruang Pengelola (`/admin`)
- **Beranda Admin**: Ringkasan jumlah konten & anggota, tabel berita terbaru, dan log aktivitas terakhir.
- **Kelola Konten**: CRUD Berita (termasuk hapus massal), CRUD Galeri (multi-foto, pilih sampul, hapus foto), dan CRUD Dokumen (atur visibilitas publik & hapus massal).
- **Kelola Organisasi**: CRUD Anggota (impor Excel/CSV dengan pratinjau, ekspor Excel/CSV terfilter, unduh templat, hapus massal, toggle tampil di situs) serta CRUD Pengurus.
- **Pengaturan Panel**: Ubah Hero Beranda, informasi Kontak Situs (email, telepon, WhatsApp, jam layanan, alamat), dan manajemen pengguna panel (tambah, ubah, aktif/nonaktif, reset sandi sementara, hapus).
- **Pengaturan Akun & Keamanan**: Ganti kata sandi pribadi, wajib ganti kata sandi saat login pertama, rate limiting login, dan halaman riwayat aktivitas lengkap (`/admin/aktivitas`).

---

## Peran & Hak Akses

Hak akses dikelola melalui `spatie/laravel-permission`:

| Peran | Cakupan Akses |
| :--- | :--- |
| **Admin** (`admin`) | Akses penuh ke seluruh fitur, pengaturan situs, manajemen pengguna panel, dan riwayat aktivitas. |
| **Pengelola** (`pengelola`) | Mengelola konten publik: Berita, Galeri, dan Dokumen. |
| **Koordinator Wilayah** (`koordinator_wilayah`) | Mengelola, mengimpor, dan mengekspor data Anggota khusus pada satu wilayah penugasan. |

---

## Prasyarat Sistem

- **PHP** `>= 8.3` dengan ekstensi: `pdo_pgsql`, `gd` (dukungan WebP), `zip`, `mbstring`, `openssl`, `fileinfo`
- **Database**: PostgreSQL `>= 14`
- **Composer** `>= 2.x`
- **Node.js** `>= 20.x` & **npm**

---

## Instalasi Lokal

1. **Salin repositori & pasang dependensi**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi PostgreSQL pada `.env`:
   ```env
   APP_NAME="Paguyuban Purna Nindya"
   APP_LOCALE=id
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=purna_nk
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

3. **Migrasi, seeding awal, dan symlink penyimpanan**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   > `DatabaseSeeder` menjalankan `ProduksiSeeder` (peran & izin Spatie serta pengaturan situs awal).

4. **Buat akun Admin pertama**
   ```bash
   php artisan admin:buat-akun-pertama
   ```
   Ikuti petunjuk interaktif di terminal (kata sandi minimal 12 karakter).

5. **Jalankan server pengembangan**
   ```bash
   npm run dev
   php artisan serve
   ```
   Atau untuk build aset produksi:
   ```bash
   npm run build
   ```

---

## Panduan Deploy Produksi

1. Pastikan `.env` produksi menggunakan pengaturan aman:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.or.id
   SESSION_SECURE_COOKIE=true
   ```
2. Pasang dependensi dan build aset:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```
3. Pastikan file `public/hot` **tidak** ada di server produksi.
4. Jalankan migrasi, seeder dasar, symlink storage, dan optimasi cache:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan optimize
   ```
5. Buat akun admin awal (jika database masih kosong):
   ```bash
   php artisan admin:buat-akun-pertama
   ```
6. Masuk ke `/login`, lalu lengkapi data **Hero Beranda** dan **Kontak Situs** melalui menu **Pengaturan**.

---

## Pengujian & Kualitas Kode

- **Menjalankan seluruh pengujian otomatis (PHPUnit)**:
  ```bash
  php artisan test
  ```
- **Memformat kode PHP (Laravel Pint)**:
  ```bash
  vendor/bin/pint
  ```
- **Audit keamanan paket PHP**:
  ```bash
  composer audit
  ```
