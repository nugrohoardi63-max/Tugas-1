# Panduan Demo & Video YouTube — Inventory App (Final Project)

Dokumen ini berisi cara menjalankan aplikasi, akun demo yang sudah di-seed, serta kerangka naskah untuk memenuhi poin **Upload Video di YouTube (15 poin)**.

---

## 1. Cara Menjalankan Aplikasi

Jalankan perintah berikut dari folder `D:\inventoryapp_ardi`:

```powershell
D:\wamp64\bin\php\php8.3.28\php.exe -d xdebug.mode=off artisan serve
```

Lalu buka browser ke: `http://127.0.0.1:8000`

### Akun Demo (Hasil `DatabaseSeeder`)

| Role | Email | Password | Status Profile Awal |
| --- | --- | --- | --- |
| **Admin** | `admin@inventory.test` | `password` | Sudah terisi (siap demo **Update Profile**) |
| **Staff** | `staff@inventory.test` | `password` | Kosong (siap demo **Create Profile**) |

---

## 2. Kerangka Video Simulasi YouTube (15 Poin)

Pastikan video mencakup 5 bagian wajib berikut:

### A. Pengenalan Diri
- Sebutkan nama lengkap, asal/kelas bootcamp, dan tujuan pembuatan video.

### B. Judul Proyek Akhir
- Contoh judul YouTube: **`Final Project Laravel - Aplikasi Manajemen Inventaris (Inventory App) | [Nama Anda]`**

### C. Fitur-Fitur yang Dikerjakan
Jelaskan secara singkat 5 komponen utama yang telah diselesaikan:
1. **CRUD Product + File Upload Image (40 poin)** — Tambah, lihat, edit, hapus produk lengkap dengan upload & penggantian gambar produk serta kategori.
2. **Authentication (10 poin)** — Login, Register (default role `staff`), dan Logout menggunakan session Laravel.
3. **Middleware Role Admin & Staff (10 poin)** — Proteksi route:
   - `admin`: akses penuh (CRUD Category, CRUD Product, Transaction, Profile).
   - `staff`: akses daftar & detail Product, fitur Transaction, dan Profile (ditolak 403 jika membuka route CRUD Category atau create/edit/delete Product).
4. **Relasi Antar Tabel sesuai ERD (10 poin)** —
   - `User` 1:1 `Profile` (Create & Update Profile sesuai user login).
   - `Category` 1:N `Product` (menampilkan daftar produk di halaman Detail Category, dan menampilkan nama Category di halaman daftar & detail Product).
   - `Product` 1:N `Transaction` dan `User` 1:N `Transaction`.
5. **Fitur Transaction (15 poin)** — Daftar transaksi barang masuk (`in`) dan keluar (`out`) dengan filter, buat transaksi baru (baik dari halaman Transaction, daftar Produk, maupun langsung di halaman Detail Produk), pembaruan stok otomatis + validasi stok mencukupi, dilindungi middleware `role:admin,staff`.

### D. Urutan Demo Fitur (Alur Rekam Layar)
1. **Halaman Utama (Guest)** → Tunjukkan halaman landing, lalu klik **Register** untuk mendaftarkan akun baru (tunjukkan otomatis login sebagai `STAFF`).
2. **Demo Role Staff**:
   - Buka **Profile** → demo **Create Profile** (`age` dan `bio`) → lalu demo **Update Profile**.
   - Coba buka `/category` atau `/product/create` di URL bar → tunjukkan halaman **403 Akses Ditolak** (bukti middleware `admin` bekerja).
   - Buka **Produk** → tunjukkan nama **Kategori** tampil di setiap produk, klik tombol **Detail** dan tombol **Transaksi**.
   - Di halaman **Detail Produk** → catat transaksi **Masuk (In)** dan **Keluar (Out)** langsung dari form cepat, tunjukkan stok berubah otomatis & riwayat transaksi bertambah.
   - Buka halaman **Transaksi** → tunjukkan filter **Semua / Masuk / Keluar** dan catat transaksi baru dari menu **+ Buat Transaksi**.
   - Klik **Logout**.
3. **Demo Role Admin**:
   - **Login** sebagai `admin@inventory.test` / `password`.
   - Buka **Kategori** → buat kategori baru, edit, lalu buka **Detail Kategori** untuk menunjukkan **Daftar Produk dari relasi** di dalam kategori tersebut.
   - Buka **Produk** → klik **+ Tambah Produk**, isi form + **upload file gambar**, simpan, lalu tunjukkan gambar & nama kategorinya tampil di daftar produk.
   - Edit produk (ganti gambar / harga) → tunjukkan perubahan tersimpan.
   - Hapus produk uji coba → tunjukkan produk & file gambarnya terhapus.
   - Buka **Transaksi** → tunjukkan Admin juga dapat melihat dan membuat transaksi.

### E. Kesimpulan
- Ringkas seluruh fitur yang berhasil berjalan sesuai spesifikasi & ERD, serta ucapan terima kasih.
