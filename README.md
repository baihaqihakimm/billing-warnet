# Sistem Billing Warnet & Kantin Terintegrasi

Aplikasi web operasional warnet berbasis **Laravel 12** dan **Tailwind CSS 4** untuk mengelola inventaris unit PC, sesi *open billing* per jam, pesanan kantin (F&B) dengan pemotongan stok, serta laporan pendapatan siap cetak.

## Fitur Utama

* **Autentikasi & Hak Akses (Role):** Login berbasis session dengan pembagian hak akses `admin` dan `petugas` menggunakan middleware `CheckAdminRole`, dilengkapi halaman profil dan ubah password.

* **Master Data (Khusus Admin):** Pengelolaan Kategori PC (Reguler, Gaming, VIP), Unit PC beserta status operasional, dan Menu Kantin beserta harga dan stok.

* **Dashboard Monitoring PC:** Kartu status seluruh unit PC (`tersedia`, `digunakan`, `maintenance`) dengan *live duration timer* dan ringkasan pendapatan harian.

* **Transaksi (`DB::transaction` + `lockForUpdate`):**

  * **Check-in:** Memvalidasi ketersediaan PC, menyimpan *snapshot* tarif per jam saat sesi dimulai, dan mengubah status PC ke `digunakan`.

  * **Pesanan Kantin Multi-Item:** Menambahkan beberapa menu sekaligus, memotong stok otomatis, dan melakukan *rollback* penuh jika salah satu item kekurangan stok.

  * **Pembatalan Item Kantin:** Membatalkan item pesanan pada sesi aktif sekaligus mengembalikan stok menu secara otomatis.

  * **Check-out:** Menghitung durasi penggunaan (pembulatan ke atas per 1 jam, minimal 1 jam), total biaya PC + kantin, dan mengembalikan status PC ke `tersedia`.

* **Laporan & Cetak Struk:** Filter laporan pendapatan berdasarkan rentang tanggal, tampilan cetak laporan A4, serta cetak struk transaksi per sesi.

## Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel 12

* **Database:** SQLite

* **Frontend:** Blade Template, Tailwind CSS 4, Vite, Vanilla JavaScript

## Struktur Basis Data (6 Tabel)

1. `users` — Akun `admin` dan `petugas`.

2. `pc_categories` — Master kelas PC dan `tarif_per_jam`.

3. `pcs` — Master unit komputer beserta spesifikasi dan status (`tersedia`, `digunakan`, `maintenance`).

4. `menus` — Master makanan dan minuman kantin beserta harga dan stok.

5. `billing_sessions` — Header transaksi sesi penggunaan PC.

6. `session_orders` — Detail transaksi pesanan kantin per sesi.

## Instalasi Lokal

1. Clone repository dan masuk ke folder project:

   ```
   git clone https://github.com/USERNAME/billing-warnet.git
   cd billing-warnet
   
   ```

2. Install dependensi PHP dan Node.js:

   ```
   composer install
   npm install
   
   ```

3. Salin file environment dan generate application key:

   ```
   cp .env.example .env
   php artisan key:generate
   
   ```

4. Pastikan `.env` menggunakan `DB_CONNECTION=sqlite` dan file `database/database.sqlite` tersedia, lalu jalankan migrasi beserta data awal:

   ```
   php artisan migrate --seed
   
   ```

5. Build aset frontend dan jalankan server:

   ```
   npm run build
   php artisan serve
   
   ```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

## Akun Default (Seeder)

| Role | Email | Password | 
| ----- | ----- | ----- | 
| Admin | `admin@warnet.test` | `password` | 
| Petugas | `petugas@warnet.test` | `password` | 
