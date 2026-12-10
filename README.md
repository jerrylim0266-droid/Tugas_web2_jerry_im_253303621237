projek ke 1# kasir penjualan


projek ke 2 # Sistem Informasi Penggajian Karyawan

Aplikasi web sederhana untuk mengelola data karyawan, menghitung penggajian, dan mencatat status pembayaran gaji menggunakan PHP dan MySQL.

## Fitur

- Dasbor transaksi: jumlah karyawan, penggajian bulan ini, total gaji bersih, dan pembayaran yang menunggu.
- Tambah dan hapus data karyawan.
- NIK/NIP wajib diisi dan harus unik untuk setiap karyawan.
- Proses penggajian dengan validasi agar satu karyawan tidak diproses dua kali pada bulan yang sama.
- Catat metode pembayaran, referensi, dan status pembayaran.
- Riwayat penggajian dan pembayaran.

## Teknologi

- PHP dengan ekstensi MySQLi
- MySQL atau MariaDB
- HTML dan CSS

## Persiapan database

1. Pastikan MySQL atau MariaDB berjalan.
2. Buat database dan tabel dengan mengimpor `database.sql`, misalnya melalui phpMyAdmin.
3. Sesuaikan host, nama pengguna, kata sandi, dan nama database pada `koneksi.php`.

Skema menyimpan `id` sebagai primary key karyawan karena dipakai sebagai relasi penggajian. NIK/NIP memiliki batasan unik agar satu nomor induk tidak bisa digunakan untuk beberapa karyawan.

## Menjalankan aplikasi

Dari folder proyek, jalankan server PHP bawaan:

```powershell
php -S 127.0.0.1:8000
```

Buka aplikasi di browser:

<http://127.0.0.1:8000/index.php>

## Tangkapan layar

![Dasbor Sistem Informasi Penggajian Karyawan](screenshot-dashboard.png)

## Catatan pembayaran

Aplikasi hanya mencatat metode dan status pembayaran. Aplikasi tidak mengirim uang secara otomatis; transfer harus dilakukan di luar aplikasi sebelum status ditandai sebagai dibayar.
