<?php
require "koneksi.php";

$jumlahKaryawan = (int)$conn->query(
    "SELECT COUNT(*) AS total FROM karyawan"
)->fetch_assoc()['total'];

$awalBulan = date('Y-m-01');
$awalBulanBerikutnya = date('Y-m-01', strtotime('first day of next month'));
$statistikBulanIni = $conn->prepare(
    "SELECT COUNT(*) AS total_penggajian,
            COALESCE(SUM(gaji_bersih), 0) AS total_gaji_bersih
     FROM penggajian
     WHERE tanggal >= ? AND tanggal < ?"
);
$statistikBulanIni->bind_param("ss", $awalBulan, $awalBulanBerikutnya);
$statistikBulanIni->execute();
$statistikBulanIni = $statistikBulanIni->get_result()->fetch_assoc();

$menungguPembayaran = (int)$conn->query(
    "SELECT COUNT(*) AS total FROM pembayaran_gaji WHERE status = 'menunggu'"
)->fetch_assoc()['total'];

$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$riwayat = $conn->query(
    "SELECT p.*, k.nama, pg.metode, pg.status AS status_pembayaran,
            pg.referensi, pg.dibayar_pada
     FROM penggajian p 
     JOIN karyawan k ON p.karyawan_id = k.id 
     LEFT JOIN pembayaran_gaji pg ON pg.penggajian_id = p.id
     ORDER BY p.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penggajian Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
        }
        header {
            background: #174ea6;
            color: white;
            padding: 22px;
            text-align: center;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 16px;
        }
        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px #ddd;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #fff;
            border-left: 4px solid #174ea6;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
            padding: 18px;
        }
        .stat-card p {
            color: #555;
            margin: 0 0 8px;
        }
        .stat-card strong {
            color: #174ea6;
            font-size: 1.5rem;
        }
        .dashboard-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #174ea6;
            color: white;
        }
        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin: 6px 0 14px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        button, .btn {
            background: #174ea6;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .danger { background: #c62828; }
        .success { background: #218838; }
        .error {
            background: #ffebee;
            border: 1px solid #ef9a9a;
            border-radius: 5px;
            color: #b71c1c;
            margin-bottom: 16px;
            padding: 12px;
        }
        .table-wrap { overflow-x: auto; }
    </style>
</head>
<body>

<header>
    <h1>Sistem Informasi Penggajian Karyawan</h1>
    <p>Aplikasi PHP dan MySQL</p>
</header>

<div class="container">

    <?php if (($_GET['error'] ?? '') === 'duplicate'): ?>
        <div class="error" role="alert">
            Tidak bisa memasukkan karyawan yang sama. Data karyawan tersebut sudah terdaftar.
        </div>
    <?php elseif (($_GET['error'] ?? '') === 'duplicate_nip'): ?>
        <div class="error" role="alert">
            NIK/NIP ini sudah terdaftar. Gunakan nomor induk karyawan yang berbeda.
        </div>
    <?php endif; ?>

    <section class="card" id="dashboard">
        <h2>Dasbor Transaksi</h2>
        <div class="dashboard-grid">
            <div class="stat-card">
                <p>Jumlah Karyawan</p>
                <strong><?= $jumlahKaryawan ?></strong>
            </div>
            <div class="stat-card">
                <p>Penggajian Bulan Ini</p>
                <strong><?= (int)$statistikBulanIni['total_penggajian'] ?></strong>
            </div>
            <div class="stat-card">
                <p>Total Gaji Bersih Bulan Ini</p>
                <strong><?= rupiah($statistikBulanIni['total_gaji_bersih']) ?></strong>
            </div>
            <div class="stat-card">
                <p>Menunggu Pembayaran</p>
                <strong><?= $menungguPembayaran ?></strong>
            </div>
        </div>
        <div class="dashboard-actions">
            <a class="btn" href="#proses-penggajian">Proses Penggajian</a>
            <a class="btn success" href="#tambah-karyawan">Tambah Karyawan</a>
            <a class="btn" href="#riwayat-penggajian">Lihat Riwayat Transaksi</a>
        </div>
    </section>

    <!-- Form Tambah Karyawan -->
    <div class="card" id="tambah-karyawan">
        <h2>Tambah Karyawan</h2>
        <form action="tambah_karyawan.php" method="POST">
            <label>NIK / NIP Karyawan</label>
            <input type="text" name="nip" placeholder="Nomor induk karyawan" maxlength="20" required>

            <label>Nama Karyawan</label>
            <input type="text" name="nama" placeholder="Nama Karyawan" required>

            <label>Jabatan</label>
            <input type="text" name="jabatan" placeholder="Jabatan" required>

            <label>Gaji Pokok (Rp)</label>
            <input type="number" name="gaji_pokok" placeholder="Gaji Pokok" min="0" step="0" required>

            <label>Tunjangan (Rp)</label>
            <input type="number" name="tunjangan" placeholder="Tunjangan" min="0" step="0" required>

            <button type="submit">Simpan Karyawan</button>
        </form>
    </div>

    <!-- Data Karyawan -->
    <div class="card">
        <h2>Data Karyawan</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>NIK / NIP</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; ?>
                <?php while ($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nip']) ?></td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['jabatan']) ?></td>
                    <td><?= rupiah($row['gaji_pokok']) ?></td>
                    <td><?= rupiah($row['tunjangan']) ?></td>
                    <td>
                        <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Hapus karyawan?')">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <button class="danger" type="submit">Hapus lewat admin</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- Proses Penggajian -->
    <div class="card" id="proses-penggajian">
        <h2>Proses Penggajian</h2>
        <p>Metode dan status di sini hanya dicatat. Aplikasi tidak mengirim uang secara otomatis.</p>
        <form action="proses_gaji.php" method="POST">
            <label>Pilih Karyawan</label>
            <select name="karyawan_id" required>
                <option value="">-- Pilih Karyawan --</option>
                <?php 
                $list = $conn->query("SELECT id, nama FROM karyawan ORDER BY nama");
                while ($k = $list->fetch_assoc()): 
                ?>
                    <option value="<?= (int)$k['id'] ?>"><?= e($k['nama']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" required>
                <option value="">-- Pilih metode --</option>
                <?php foreach (daftarMetodePembayaran() as $kode => $label): ?>
                    <option value="<?= e($kode) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>

            <label>Potongan (Rp)</label>
            <input type="number" name="potongan" value="0" min="0" step="0.01" required>

            <button class="success" type="submit">Hitung dan Simpan Gaji</button>
        </form>
    </div>

    <!-- Riwayat Penggajian -->
    <div class="card" id="riwayat-penggajian">
        <h2>Riwayat Penggajian</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Referensi Transfer</th>
                    <th>Tindakan</th>
                </tr>
                <?php while ($g = $riwayat->fetch_assoc()): ?>
                <tr>
                    <td><?= e($g['tanggal']) ?></td>
                    <td><?= e($g['nama']) ?></td>
                    <td><?= rupiah($g['gaji_pokok']) ?></td>
                    <td><?= rupiah($g['tunjangan']) ?></td>
                    <td><?= rupiah($g['potongan']) ?></td>
                    <td><strong><?= rupiah($g['gaji_bersih']) ?></strong></td>
                    <td><?= e($g['metode'] ?? 'Belum dicatat') ?></td>
                    <td>
                        <?php if ($g['status_pembayaran'] === 'dibayar'): ?>
                            Dibayar<?= $g['dibayar_pada'] ? ' pada ' . e($g['dibayar_pada']) : '' ?>
                        <?php elseif ($g['status_pembayaran'] === 'menunggu'): ?>
                            Menunggu pembayaran
                        <?php else: ?>
                            Belum dicatat
                        <?php endif; ?>
                    </td>
                    <td><?= e($g['referensi'] ?? '-') ?></td>
                    <td>
                        <?php if (!$g['status_pembayaran']): ?>
                            <form action="pembayaran_gaji.php" method="POST">
                                <input type="hidden" name="aksi" value="catat">
                                <input type="hidden" name="penggajian_id" value="<?= (int)$g['id'] ?>">
                                <select name="metode" required>
                                    <option value="">-- Pilih metode --</option>
                                    <?php foreach (daftarMetodePembayaran() as $kode => $label): ?>
                                        <option value="<?= e($kode) ?>"><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Catat metode</button>
                            </form>
                        <?php elseif ($g['status_pembayaran'] === 'menunggu'): ?>
                            <form action="pembayaran_gaji.php" method="POST" onsubmit="return confirm('Pastikan transfer benar-benar sudah dilakukan di luar aplikasi.')">
                                <input type="hidden" name="aksi" value="tandai_dibayar">
                                <input type="hidden" name="penggajian_id" value="<?= (int)$g['id'] ?>">
                                <input type="text" name="referensi" maxlength="100" placeholder="No. referensi (opsional)">
                                <button class="success" type="submit">Tandai sudah dibayar</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>