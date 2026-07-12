# SimpleCart E-Commerce Starter Kit

## Project Description
SimpleCart adalah platform e-commerce (toko online) komprehensif yang dibangun menggunakan kerangka kerja Laravel. Proyek ini dirancang sebagai *starter-kit* yang ringan namun sangat bertenaga, menyediakan antarmuka pengguna yang ramah pelanggan untuk pengalaman belanja yang mulus (*seamless*), sekaligus panel kontrol Admin (*Dashboard*) yang dinamis untuk manajemen toko. Proyek ini mengimplementasikan konsep "1-Step Checkout" modern serta simulasi gateway pembayaran (SneatPay).

## Core Features

### 🛍️ Customer (Pembeli)
- **Katalog Produk:** Menjelajahi berbagai produk dengan fitur pencarian.
- **Keranjang Belanja (Session-based):** Menambah, mengurangi kuantitas, atau menghapus produk dari keranjang tanpa perlu memuat ulang database secara berlebihan.
- **1-Step Checkout:** Mengisi alamat pengiriman dan nomor WhatsApp langsung di dalam halaman keranjang belanja untuk efisiensi.
- **SneatPay Simulator:** Simulasi konfirmasi pembayaran yang mengubah status pesanan secara *real-time*.
- **Riwayat Pesanan:** Melacak riwayat pesanan (Lunas, Belum Dibayar, Dikirim, dsb) beserta rincian barang melalui jendela pop-up (Modal).

### 👨‍💼 Admin (Pemilik Toko)
- **Dynamic Dashboard:** Ringkasan statistik toko secara *real-time*, termasuk Total Omset, Total Pesanan, Total Produk, dan Jumlah Pelanggan.
- **Manajemen Kategori:** Menambahkan, mengedit, dan menghapus kategori produk.
- **Manajemen Produk:** Mengontrol inventaris barang, lengkap dengan unggah gambar (terintegrasi dengan *storage link*) dan validasi stok.
- **Manajemen Pesanan:** Memantau seluruh pesanan masuk. Pesanan yang sudah dibayar (`PAID`) secara otomatis akan disortir di urutan paling atas agar mudah diproses. Admin dapat melihat rincian setiap pesanan pelanggan melalui Modal.

## Tech Stack

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-07405E?style=for-the-badge&logo=sqlite&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

- **Backend:** Laravel 11.x (PHP 8.2+)
- **Database:** SQLite (Bawaan) / MySQL / PostgreSQL didukung
- **Frontend:** HTML5, CSS3, JavaScript
- **UI Framework:** Bootstrap 5 (menggunakan *template* [Sneat Admin](https://themeselection.com/item/sneat-bootstrap-html-admin-template/))
- **Icons:** Boxicons

## Installation Steps

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di mesin lokal Anda:

1. **Kloning Repositori:**
   ```bash
   git clone <repository-url>
   cd starter-kit
   ```

2. **Instalasi Dependensi PHP:**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Salin *file* konfigurasi dan hasilkan kunci aplikasi.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Opsional: Sesuaikan pengaturan database di file `.env` jika tidak menggunakan SQLite)*

4. **Migrasi dan Seeder (Data Awal):**
   Ini akan membuat tabel database dan mengisi data *dummy* termasuk 2 akun bawaan (`admin@gmail.com` dan `andi@gmail.com`).
   ```bash
   php artisan migrate --seed
   ```

5. **Tautkan Storage:**
   Diperlukan agar gambar produk yang diunggah Admin dapat diakses publik.
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi sekarang dapat diakses di: `http://localhost:8000`

## License
Proyek ini bersifat *open-sourced* dan dilisensikan di bawah [MIT license](https://opensource.org/licenses/MIT). Silakan digunakan dan dimodifikasi secara bebas untuk kebutuhan belajar maupun komersial.
