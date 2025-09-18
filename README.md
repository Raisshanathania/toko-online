# Rumah Fashion

Rumah Fashion adalah sistem e-commerce lengkap yang dikembangkan dengan PHP dan MySQL. Sistem ini memiliki dua antarmuka utama: frontend untuk pelanggan dan backend admin untuk manajemen toko.

## Fitur Utama

### Frontend (Pelanggan)
1. **Autentikasi Pengguna**
   - Registrasi dan login pelanggan
   - Lupa password dan reset password
   - Keamanan CSRF protection

2. **Manajemen Produk**
   - Lihat daftar produk
   - Pencarian produk
   - Detail produk dengan gambar dan deskripsi

3. **Keranjang Belanja**
   - Tambah/hapus produk dari keranjang
   - Update jumlah produk
   - Wishlist untuk menyimpan produk favorit

4. **Proses Checkout**
   - Alur checkout 4 tahap:
     1. Alamat pengiriman
     2. Metode pengiriman
     3. Metode pembayaran
     4. Konfirmasi pesanan
   - Notifikasi email untuk setiap tahap pesanan

5. **Dashboard Pelanggan**
   - Riwayat belanja
   - Detail pesanan
   - Profil pengguna (dapat diupdate)
   - Wishlist

### Backend Admin
1. **Dasbor Admin**
   - Statistik toko (jumlah produk, pelanggan, pesanan)
   - Daftar pesanan terbaru

2. **Manajemen Produk**
   - CRUD (Create, Read, Update, Delete) produk
   - Upload gambar produk dengan validasi keamanan
   - Pagination untuk daftar produk

3. **Manajemen Pelanggan**
   - Daftar pelanggan terdaftar
   - Hapus pelanggan
   - Pagination untuk daftar pelanggan

4. **Manajemen Pesanan**
   - Daftar semua pesanan
   - Update status pesanan (pending, diproses, dikirim, selesai)
   - Detail pesanan
   - Pagination untuk daftar pesanan

5. **Laporan**
   - Laporan penjualan berdasarkan periode
   - Filter berdasarkan tanggal

6. **Keamanan Admin**
   - Login admin dengan CSRF protection
   - Lupa password dan reset password admin

## Teknologi yang Digunakan
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Keamanan**: CSRF protection, validasi input, password hashing
- **Notifikasi**: Sistem notifikasi email (simulasi)

## Instalasi
1. Clone repository ini ke dalam direktori web server Anda
2. Import database dari file `toko_online.sql`
3. Sesuaikan konfigurasi database di file `koneksi.php`
4. Jalankan file `setup_admin.php` untuk membuat akun admin
5. Jalankan file `setup_pelanggan.php` untuk membuat akun pelanggan demo

## Demo Accounts
### Admin
- Username: admin
- Password: admin123

### Pelanggan
- Email: pelanggan@gmail.com
- Password: password123

## Fitur Keamanan
- CSRF Token Protection
- Validasi dan sanitasi input
- Password hashing dengan bcrypt
- Validasi file upload
- Pagination untuk mencegah kelebihan memori

## Fitur Tambahan
- Sistem wishlist
- Notifikasi email untuk status pesanan
- Responsive design dengan Bootstrap
- Theme pink yang konsisten di seluruh aplikasi