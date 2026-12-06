Zoom Command Center
Aplikasi web untuk pemesanan (booking) Zoom bagi Perangkat Daerah di lingkungan Pemerintah Kota Medan. Pemohon mengisi form dan mengunggah surat permohonan, lalu admin memverifikasi dan menyetujui atau menolak pemesanan.
Fitur
Untuk pemohon (publik)
Melihat kalender jadwal Zoom dan daftar booking (disetujui, ditolak, menunggu verifikasi) di halaman Home
Mengisi form pemesanan: perangkat daerah, tanggal, jam, judul meeting, nama pemesan, nomor WhatsApp
Unggah surat permohonan (wajib, format PDF, maksimal 2 MB)
Mendapat struk pemesanan dengan kode booking unik (contoh: `ZM-AB12CD34`)
Untuk admin
Login admin
Dashboard ringkasan jumlah booking per status
Daftar booking: menunggu verifikasi, disetujui, ditolak
Halaman detail booking dan membuka surat permohonan
Menyetujui atau menolak booking
Teknologi
PHP 8.2+ dan Laravel 12
SQLite (bawaan, tanpa perlu install database)
Blade dan Bootstrap
Cara Instalasi
Pastikan PHP, Composer, dan Node.js sudah terpasang.
```bash
# 1. Unduh project
git clone https://github.com/nurkhairunisanisa355-cmd/zoom-command-center.git
cd zoom-command-center

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan file pengaturan
cp .env.example .env
php artisan key:generate

# 4. Siapkan database (SQLite) lalu isi data awal
touch database/database.sqlite
php artisan migrate --seed

# 5. Hubungkan folder penyimpanan file
php artisan storage:link

# 6. Jalankan aplikasi
npm run build
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.
> Pengguna Windows: untuk langkah `cp` dan `touch`, salin file `.env.example` menjadi `.env` secara manual, dan buat file kosong `database/database.sqlite` lewat File Explorer.
Akun Admin (Demo)
	
Alamat login	`/login`
Email	`admin@diskominfo.test`
Password	`admin12345`
Ganti password ini jika aplikasi dipakai di server sungguhan.
Alur Penggunaan
Pemohon membuka halaman Booking, mengisi form, dan mengunggah surat PDF.
Sistem membuat struk dengan kode booking, dengan status awal Menunggu Verifikasi.
Admin login, membuka detail booking, memeriksa surat, lalu menekan Setujui atau Tolak.
Booking yang disetujui tampil di kalender dan daftar jadwal di halaman Home.
Struktur Singkat
```
app/Http/Controllers/   HomeController, BookingController, AdminController, AuthController
app/Models/             Booking, PerangkatDaerah, User
database/migrations/    tabel perangkat_daerah dan bookings
database/seeders/       data perangkat daerah dan akun admin
resources/views/        tampilan Home, Booking, Struk, dan halaman admin
routes/web.php          daftar route aplikasi
```
Screenshot
(Tambahkan screenshot halaman Home, Booking, Struk, dan Dashboard Admin di sini.)
Dibuat Oleh
Dikembangkan sebagai bagian dari kegiatan magang.
