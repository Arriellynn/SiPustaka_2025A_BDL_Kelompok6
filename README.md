# SiPustaka — PHP Native + MySQL

Prototype web aplikasi SiPustaka sesuai desain pink–ungu–biru pastel.

## Cara menjalankan (XAMPP)
1. Salin folder `sipustaka` ke `C:\xampp\htdocs\`.
2. Buka XAMPP dan nyalakan Apache + MySQL.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import `sipustaka/database/database.sql`.
5. Buka `http://localhost/sipustaka`.

## Fitur
- Dashboard statistik dan chart transaksi bulanan 2026.
- Katalog buku: cari, filter tahun, sort, tambah/edit/hapus, hitung dipinjam & tersedia.
- Anggota: tambah/edit/hapus, pencarian, filter anggota belum pernah meminjam dan anggota dengan >3 buku berbeda.
- Sirkulasi: peminjaman dengan validasi stok, daftar peminjaman aktif, pengembalian.
- Laporan: judul per penerbit, total stok per pengarang (>10), transaksi bulanan.
- PDO prepared statements, transaksi saat peminjaman.

## Catatan
Database menggunakan nama `db_perpustakaan`, tabel `anggota`, `buku`, `peminjaman`. Koneksi default XAMPP: user `root`, password kosong; sesuaikan di `config/db.php` bila berbeda.
