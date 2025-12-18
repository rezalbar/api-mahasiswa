# Tugas Restful API Mahasiswa - CodeIgniter 4

Project ini adalah API sederhana untuk mengelola data mahasiswa menggunakan framework CodeIgniter 4 untuk mata kuliah pemrograman mobile.

## Fitur Utama
- Menampilkan data mahasiswa dalam format JSON.
- Terhubung dengan database MySQL `db_mobile_reza`.
- Menggunakan Migrations dan Seeders untuk manajemen database.

## Cara Menjalankan Project
1. Clone repository ini.
2. Pastikan XAMPP (Apache & MySQL) sudah aktif.
3. Buat database bernama `db_mobile_reza` di phpMyAdmin.
4. Sesuaikan konfigurasi database di file `.env`.
5. Jalankan migrasi dan seeder:
   ```bash
   php spark migrate
   php spark db:seed MahasiswaSeeder