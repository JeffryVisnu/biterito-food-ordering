# 🌯 Biterito

Aplikasi web pemesanan makanan untuk **Biterito**, hidangan praktis bergizi seimbang yang bisa disantap sambil bekerja. Pelanggan memilih menu, checkout, lalu membayar via QRIS/transfer dan mengunggah bukti pembayaran. Admin mengelola pesanan dari dashboard.

## ✨ Fitur

**Pelanggan**
- Melihat menu (Biterito Gulai, Rendang, Balado, minuman, dll.)
- Keranjang belanja dan checkout
- Memilih sesi pengantaran
- Halaman pembayaran QRIS/transfer dengan unggah bukti bayar

**Admin**
- Login admin (dengan *rate limiting*)
- Dashboard daftar pesanan
- Detail pesanan, ubah status pesanan dan status pembayaran
- Membuka pesan WhatsApp yang sudah terisi untuk mengabari status pesanan ke pelanggan (dikirim manual)
- Hapus pesanan

## 🛠️ Teknologi

- [Laravel 12](https://laravel.com) (PHP 8.2)
- MySQL
- Tailwind CSS 4 + Vite
- Deploy dengan Nixpacks (lihat `nixpacks.toml`)

## 🚀 Menjalankan Secara Lokal

```bash
git clone https://github.com/JeffryVisnu/biterito-food-ordering.git
cd biterito-food-ordering

composer install
npm install

cp .env.example .env
php artisan key:generate
# atur DB_DATABASE, DB_USERNAME, DB_PASSWORD di file .env
# isi juga ADMIN_PASSWORD dengan password admin pilihanmu

php artisan migrate --seed   # membuat tabel + data menu & akun admin
npm run dev                  # di terminal terpisah
php artisan serve
```

Buka `http://localhost:8000` untuk halaman menu dan `http://localhost:8000/admin/login` untuk dashboard admin.

Untuk mengganti password admin, jalankan `php artisan admin:password`. Semua sesi login yang aktif ikut dikeluarkan.

## 📁 Struktur Singkat

```
app/Http/Controllers   MenuController, CartController, OrderController, AdminController
app/Models             Product, Order, OrderItem, User
database/seeders       ProductSeeder, AdminSeeder
resources/views        menu, cart, payment, admin
```
