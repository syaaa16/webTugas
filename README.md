# webTugas - Dashboard Manajemen Akun (Finnger.ID)

Projek ini adalah dashboard admin sederhana untuk mengelola data pengguna, dibangun dengan PHP dan MySQL. Projek ini dilengkapi dengan animasi modern dan desain responsif.

## 🚀 Fitur Utama
- **Sistem Login & Register**: Keamanan akses akun.
- **Dashboard Statistik**: Menampilkan total user secara realtime.
- **Animasi Logic**: Efek *reveal up* dan *staggered animation* saat halaman dimuat.
- **Responsive Design**: Tampilan optimal di HP, Tablet, maupun Desktop.
- **Database Management**: CRUD dasar untuk data pengguna.

## 📂 Penjelasan File Database (.sql)
Terdapat dua file database di dalam repositori ini, silakan pilih salah satu sesuai kebutuhan:

1. **`db_users.sql` (Sangat Disarankan)**
   - Isinya mencakup instruksi untuk membuat **seluruh database** beserta tabelnya.
   - Gunakan ini jika Bapak/Ibu ingin mengimpor semuanya dalam satu langkah tanpa membuat database manual terlebih dahulu.

2. **`users.sql`**
   - Hanya berisi struktur dan data untuk **tabel `users`** saja.
   - Gunakan ini jika sudah membuat database secara manual dan hanya ingin memasukkan tabelnya saja.

## 🛠️ Langkah-Langkah Instalasi

1. **Persiapan Database**:
   - Buka **phpMyAdmin**.
   - Klik tab **Import**.
   - Pilih file `db_users.sql` dari folder projek ini.
   - Klik **Go/Import**.

2. **Konfigurasi Koneksi**:
   - Pastikan pengaturan di file `connect.php` sudah sesuai dengan server lokal Anda (host, username, password, dan nama database).

3. **Menjalankan Aplikasi**:
   - Pindahkan folder `webTugas` ke dalam direktori `htdocs` (jika menggunakan XAMPP).
   - Akses melalui browser di `localhost/webTugas/login.php`.

## 💻 Tech Stack
- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Animation & Grid)
- **Font**: Inter (Google Fonts)

---
