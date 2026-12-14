#projek 1 

# Sistem Kasir Minimarket

Aplikasi kasir minimarket sederhana berbasis PHP native dan MySQL/MariaDB. Aplikasi dapat menampilkan daftar barang, menambah barang baru, memproses transaksi penjualan, mengurangi stok, serta menampilkan struk dan kembalian.

## Fitur

- Menampilkan daftar barang beserta harga dan stok
- Menambah data barang baru
- Memilih barang dan menentukan jumlah pembelian
- Menghitung total pembayaran dan kembalian
- Memastikan stok mencukupi sebelum transaksi
- Menyimpan penjualan beserta detail transaksi
- Mengurangi stok barang setelah transaksi berhasil
- Menampilkan struk pembayaran yang dapat dicetak

## Teknologi

- PHP 8
- MySQL atau MariaDB
- PDO untuk koneksi database
- HTML dan CSS
- phpMyAdmin atau MySQL Client

## Struktur Database

File `db_minimarket.sql` berisi database `db_minimarket` beserta data awal. Tabel utama aplikasi:

| Tabel | Fungsi |
|---|---|
| `barang` | Menyimpan kode, nama, harga, dan stok barang |
| `penjualan` | Menyimpan tanggal, total, pembayaran, dan kembalian |
| `detail_penjualan` | Menyimpan barang, jumlah, harga, dan subtotal pada setiap transaksi |

## Struktur File

```text
.
├── db_minimarket.sql
├── index.php
├── koneksi.php
├── tambah_barang.php
├── transaksi.php
└── README.md
```

## Persyaratan

- XAMPP, Laragon, atau web server lain
- PHP 8.x
- MySQL atau MariaDB
- Browser web

## Cara Instalasi

1. Letakkan folder proyek di direktori web server.

   Contoh untuk XAMPP:

   ```text
   C:\xampp\htdocs\web-2-projek
   ```

2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

3. Buka phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

4. Buat database bernama `db_minimarket`, lalu import file:

   ```text
   db_minimarket.sql
   ```

5. Sesuaikan pengaturan database pada `koneksi.php` jika diperlukan:

   ```php
   $host = "localhost";
   $user = "root";
   $password = "";
   $database = "db_minimarket";
   ```

6. Jalankan aplikasi melalui browser:

   ```text
   http://localhost/web-2-projek/
   ```

## Cara Penggunaan

### Menambah Barang

1. Buka halaman utama.
2. Klik **Tambah Barang**.
3. Isi kode barang, nama barang, harga, dan stok.
4. Klik **Simpan Barang**.

Kode barang harus unik dan tidak boleh digunakan lebih dari satu kali.

### Melakukan Transaksi

1. Klik **Transaksi Kasir** pada halaman utama.
2. Pilih barang yang tersedia.
3. Masukkan jumlah pembelian.
4. Masukkan uang pembayaran.
5. Klik **Proses Transaksi**.

Aplikasi akan menolak transaksi jika:

- Jumlah pembelian kurang dari satu
- Stok barang tidak mencukupi
- Uang pembayaran lebih kecil dari total belanja

Jika transaksi berhasil, struk akan ditampilkan beserta informasi total, pembayaran, dan kembalian. Klik **Cetak Struk** untuk mencetak melalui browser.

