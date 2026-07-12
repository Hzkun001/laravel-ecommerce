---
name: bootstrap-sneat
description: Mengunci framework UI ke Bootstrap 5 dan mengikuti standar komponen HTML Sneat Dashboard untuk multi-role e-commerce.
override: true
---

# Skill: Bootstrap 5 & Sneat Dashboard Integration

## 1. Aturan Utama UI (UI Constraints)
- **DILARANG KERAS** menggunakan utility class dari Tailwind CSS (seperti `flex`, `grid`, `bg-`, `text-`, `p-`, `m-` versi Tailwind).
- **WAJIB** menggunakan framework Bootstrap 5.3+ dan komponen bawaan template Admin Sneat.
- Semua elemen UI, form, tabel, kartu (cards), dan modal harus mengikuti struktur kelas HTML yang disediakan oleh Sneat Dashboard.

## 2. Struktur Layout, Peran, & Extend Blade
Setiap file View baru wajib memperluas (*extend*) master layout yang sesuai dengan lokasinya:

- **Area Dashboard Admin (`views/admin/`):** Wajib meng-extend layout master admin dengan pembungkus container Sneat:
  ```blade
  @extends('layouts.admin')

  @section('content')
  <div class="container-xxl flex-grow-1 container-p-y">
      <!-- Komponen Dashboard Sneat Di Sini -->
  </div>
  @endsection
  ```

- **Area Publik / Customer (`views/frontend/`):** Wajib meng-extend layout toko publik (bersih, navbar atas, tanpa sidebar):
  ```blade
  @extends('layouts.frontend')

  @section('content')
  <div class="container my-5">
      <!-- Katalog / Cart / Checkout Terbuka Di Sini -->
  </div>
  @endsection
  ```

- **Area Autentikasi (`views/auth/`):** Wajib menggunakan layout auth bersih (halaman blank/card tengah milik Sneat):
  ```blade
  @extends('layouts.auth')

  @section('content')
  <!-- Form Login/Register Menyesuaikan Card Sneat Blank Layout -->
  @endsection
  ```

## 3. Komponen Form & Tabel Standar Sneat
- **Tabel:** Gunakan class `<div class="table-responsive text-nowrap">` dan `<table class="table table-hover">`.
- **Kartu (Card):** Gunakan struktur `<div class="card">`, `<div class="card-header">`, dan `<div class="card-body">`.
- **Form Input:** Gunakan class `form-label` untuk label dan `form-control` untuk input text/textarea/date. Untuk dropdown select, gunakan class `form-select`.
- **Tombol (Buttons):** Gunakan class Bootstrap seperti `btn btn-primary` (tombol utama), `btn btn-danger` (tombol hapus), atau `btn btn-label-secondary` sesuai panduan visual Sneat.

## 4. Pesan Flash & Alert
Untuk menampilkan alert sukses atau gagal di atas komponen tabel atau form, gunakan komponen alert dismissible Bootstrap 5:
```blade
@if(session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
```
