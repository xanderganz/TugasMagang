# Sistem Presensi Sekolah (Web & API)

Sistem Informasi dan Presensi Sekolah berbasis Web dan REST API. Proyek ini dibangun menggunakan framework Laravel untuk melayani panel manajemen sekolah (Wali Kelas) dan menyediakan endpoint API untuk aplikasi mobile presensi (Flutter).

## 🚀 Fitur Utama
- **REST API Presensi:** API lengkap untuk autentikasi (Sanctum) dan pencatatan presensi masuk/pulang menggunakan validasi waktu, titik koordinat lokasi (GPS), serta foto *selfie*.
- **Dashboard Wali Kelas:** Panel khusus bagi wali kelas untuk memantau rekapitulasi absensi harian dan bulanan murid di kelasnya.
- **Manajemen Data Master:** Pengelolaan data Guru, Murid, Kelas, Mata Pelajaran, dan Jadwal Pelajaran.
- **Rekapitulasi Otomatis:** Sistem secara otomatis mendeteksi status kehadiran (Tepat Waktu, Terlambat) berdasarkan jadwal kelas.

## 🛠️ Teknologi yang Digunakan
- **Backend:** Laravel 11 (PHP)
- **Database:** PostgreSQL (via Supabase)
- **Autentikasi API:** Laravel Sanctum
- **Frontend Web:** Laravel Blade

## 📂 Struktur Proyek
- `app/Http/Controllers/` - Memuat logika utama, termasuk `AbsensiController` untuk API mobile.
- `routes/api.php` - Definisi rute REST API yang digunakan oleh aplikasi Flutter.
- `routes/web.php` - Definisi rute untuk aplikasi web panel wali kelas.
- `resources/views/` - Tampilan antarmuka web (Blade templates).

## ⚙️ Persyaratan Sistem
- PHP >= 8.2
- Composer
- PostgreSQL
- Server lokal (contoh: Laragon/XAMPP)

## 📝 Catatan
Repositori ini berisi kode untuk **Backend (Web & API)**. Aplikasi antarmuka mobile (Flutter) berada di repositori/folder terpisah.
