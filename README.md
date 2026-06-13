# Sistem Manajemen Blog (CMS) & Halaman Publik

## Informasi Mahasiswa
* **Nama Lengkap:** Mahdi Bawazir
* **NIM:** 240605110021
* **Mata Kuliah:** Pemrograman Web (UAS)

## Deskripsi Singkat
Aplikasi ini merupakan pengembangan lanjutan dari Modul 10 yang dibangun menggunakan framework Laravel. Aplikasi memfasilitasi Sistem Manajemen Konten (CMS) yang dilindungi autentikasi, serta Halaman Pengunjung publik yang dirancang dengan arsitektur MVC, menampilkan daftar artikel terbaru, detail artikel, dan fitur penyaringan berdasarkan widget kategori menggunakan Bootstrap 5.

## Langkah-langkah Menjalankan Aplikasi Secara Lokal
1. Pastikan XAMPP (Apache & MySQL) sudah berjalan.
2. Clone repositori ini: `git clone [URL_GITHUB_ANDA]`
3. Masuk ke direktori proyek: `cd aplikasi-blog-240605110021`
4. Instal dependensi PHP: `composer install`
5. Salin file environment: `cp .env.example .env` (lalu sesuaikan pengaturan database `db_blog`).
6. Generate key aplikasi: `php artisan key:generate`
7. Jalankan server lokal Laravel: `php artisan serve`
8. Akses aplikasi melalui browser di `http://127.0.0.1:8000`

## Tautan Video Demonstrasi
[Masukkan Link YouTube Unlisted Anda di sini]