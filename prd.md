# 📑 PRD FASE IMPLEMENTASI FITUR (REVISED BACKEND CORE)
## PROYEK: SIMPLECART E-COMMERCE (WORKSHOP VERSION)

---

## 1. Status Proyek Saat Ini (Current Base)
*   **Frontend**: 100% Slicing UI Selesai. File layout master (`layouts/admin`, `layouts/frontend`, `layouts/auth`) serta form statis login/register bertema Sneat sudah tertata rapi di folder `resources/views/`.
*   **Backend**: Kosong (Belum ada logika Controller Auth, belum ada sistem session auth, belum ada pembatasan rute/middleware).
*   **Fokus Sekarang**: Mengaktifkan Backend Autentikasi terlebih dahulu, baru mencicil fitur inti katalog (Day 1) dan transaksi (Day 2).

---

## 2. Peta Kerja & Urutan Implementasi (Step-by-Step Blueprint)

### 🟢 FASE DAY 1: AUTENTIKASI BACKEND, DATA, & KATALOG PUBLIK

#### Langkah 1: Menghidupkan Engine Autentikasi Backend (Core Auth)
*   **Tugas**: Membuat tampilan form login/register Sneat yang sudah Anda slice menjadi berfungsi dinamis bisa mendaftarkan akun dan masuk sistem.
*   **Aksi Bersama Antigravity**:
    *   Modifikasi tabel bawaan `users` migration untuk memastikan ada kolom `role` (String, default: 'customer').
    *   Buat `AuthController` (atau manfaatkan backend Laravel Fortify/Breeze) untuk memproses validasi input email/password, enkripsi hash password, dan session login.
    *   Buat file `DatabaseSeeder.php` untuk otomatis menyuntikkan 1 akun Admin default (`role => 'admin'`) agar Anda bisa langsung login ke dashboard Sneat.
*   **Uji Coba**: Ketik `php artisan migrate --seed`. Pastikan Anda bisa mengetik email admin di form login Sneat dan sukses menembus halaman beranda admin.

#### Langkah 2: Arsitektur Tabel & Model Katalog (The Core Data)
*   **Tugas**: Membuat struktur data agar Admin bisa memasukkan barang dan Customer bisa melihatnya.
*   **Skema Tabel (Dibuat Berurutan)**:
    *   `categories` ➡️ `id`, `name`, `slug`
    *   `products` ➡️ `id`, `category_id` (FK), `name`, `price` (Unsigned), `stock` (Integer), `description` (Text), `image` (String, Nullable).
*   **Aturan Koding Laravel 13**:
    *   Tuliskan relasi Eloquent: `Category` -> `hasMany(Product::class)` dan `Product` -> `belongsTo(Category::class)`.
    *   Gunakan standar PHP Attributes pada kelas Model: `#[Fillable(['name', 'price', ...])]`.

#### Langkah 3: Panel Kontrol Admin & Guarding Route (CRUD Sisi Belakang)
*   **Tugas**: Mengunci rute dashboard agar hanya bisa dibuka oleh admin, lalu membuat modul input produk.
*   **Aksi Backend**:
    *   Buat rute grup dengan prefix `/admin` di file `routes/web.php` dan batasi menggunakan *middleware* pengecekan role admin. Jika yang masuk adalah user dengan `role == 'customer'`, tendang balik ke halaman depan.
    *   Buat `App\Http\Controllers\Admin\ProductController.php` (CRUD lengkap dengan validasi harga/stok tidak boleh minus).
    *   Hubungkan form create/edit produk ke sistem upload gambar fisik (`Storage::disk('public')`). Pastikan Anda sudah menjalankan `php artisan storage:link`.

#### Langkah 4: Etalase Depan Toko (Frontend View)
*   **Tugas**: Melempar hasil inputan admin ke pengunjung umum.
*   **Aksi**: Ubah halaman statis `views/frontend/home.blade.php` menjadi dinamis menggunakan loop `@foreach($products as $product)` berbasis grid card Bootstrap 5. Tambahkan baris filter kotak pencarian nama produk di bagian atas katalog.

---

### 🟡 FASE DAY 2: LOGIKA TRANSAKSI & SNEATPAY SIMULATOR

#### Langkah 1: Sistem Keranjang Belanja Ringkas (Session Cart)
*   **Tugas**: Membuat pembeli bisa menampung produk belanjaan tanpa ribet menyimpan data ke DB di awal.
*   **Logika Backend**: Menggunakan Laravel Session Array (`session('cart')`). Buat fungsi tambah item (*Add to Cart*) di halaman katalog depan dan detail, serta tombol hapus (*Remove Item*) di halaman `views/frontend/cart.blade.php`.

#### Langkah 2: Pintu Gerbang Checkout & Registrasi Otomatis (The Auth Gate)
*   **Tugas**: Memaksa pengunjung umum mendaftarkan akun secara kilat sebelum mengisi alamat pembayaran.
*   **Logika Koding**:
    *   Pasang rute aman khusus pada tombol "Lanjut ke Pembayaran" di halaman cart menggunakan middleware `auth`.
    *   Jika pengunjung belum login, arahkan ke form registrasi Sneat yang backend-nya sudah Anda buat aktif di Langkah 1 tadi.
    *   Begitu tombol "Daftar Akun" diklik, simpan user dengan `role => 'customer'`, jalankan auto-login, lalu gunakan `redirect()->intended()` untuk melempar customer secara mulus langsung masuk ke halaman formulir alamat checkout (`frontend/checkout.blade.php`).

#### Langkah 3: Database Nota & Eksekusi Pembayaran SneatPay
*   **Skema Tabel (Dibuat Berurutan)**:
    *   `orders` ➡️ `id`, `user_id` (FK), `order_number` (Unique), `whatsapp_number`, `shipping_address`, `total_price`, `status` (default: 'unpaid').
    *   `order_items` ➡️ `id`, `order_id` (FK), `product_id` (FK), `price`, `quantity`.
*   **Logika Penutupan Transaksi (Wajib Aman)**:
    *   Bungkus fungsi pemindahan data dari Session Cart ke database di dalam `DB::transaction()`. Periksa sisa stok. Jika cukup, buat nomor order unik, simpan data ke tabel `orders` & `order_items`, potong sisa kolom `stock` di tabel produk, lalu bersihkan isi `session('cart')`.
    *   Arahkan customer ke halaman **SneatPay Simulator** (`views/frontend/sneatpay.blade.php`). Begitu mereka klik tombol hijau *"Konfirmasi Simulasi Bayar Sukses"*, jalankan query Eloquent sederhana untuk mengubah status order dari `unpaid` menjadi `paid` (Lunas).

#### Langkah 4: Validasi Akhir ke Dashboard Admin
*   **Aksi**: Pastikan halaman beranda admin (`admin/dashboard/index.blade.php`) membaca data transaksi secara real-time. Widget angka omset admin harus otomatis naik mendeteksi akumulasi total harga dari baris tabel `orders` yang berstatus `paid`.
