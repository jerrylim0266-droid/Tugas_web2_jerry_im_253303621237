<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id       = filter_var($_POST['karyawan_id'] ?? null, FILTER_VALIDATE_INT);
$potongan = filter_var($_POST['potongan'] ?? null, FILTER_VALIDATE_FLOAT);
$tanggal  = trim($_POST['tanggal'] ?? '');
$metode   = $_POST['metode_pembayaran'] ?? '';

$date = DateTimeImmutable::createFromFormat('Y-m-d', $tanggal);

if (!$id || $potongan === false || $potongan < 0 || !$date || $date->format('Y-m-d') !== $tanggal
    || !is_string($metode) || !array_key_exists($metode, daftarMetodePembayaran())) {
    exit("Data penggajian tidak valid.");
}

$mulai_bulan = $date->modify('first day of this month')->format('Y-m-d');
$mulai_bulan_berikutnya = $date->modify('first day of next month')->format('Y-m-d');

$conn->begin_transaction();

$stmt = $conn->prepare("SELECT gaji_pokok, tunjangan FROM karyawan WHERE id = ? FOR UPDATE");
$stmt->bind_param("i", $id);
$stmt->execute();
$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    $conn->rollback();
    exit("Karyawan tidak ditemukan.");
}

$cek_gaji = $conn->prepare(
    "SELECT id FROM penggajian
     WHERE karyawan_id = ? AND tanggal >= ? AND tanggal < ?
     LIMIT 1"
);
$cek_gaji->bind_param("iss", $id, $mulai_bulan, $mulai_bulan_berikutnya);
$cek_gaji->execute();

if ($cek_gaji->get_result()->fetch_assoc()) {
    $conn->rollback();
    exit("Gaji untuk karyawan ini sudah diproses sebelumnya pada bulan yang dipilih.");
}

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan  = (float)$karyawan['tunjangan'];

if ($potongan > $gaji_pokok + $tunjangan) {
    $conn->rollback();
    exit("Potongan melebihi total gaji.");
}

$gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

$simpan = $conn->prepare("INSERT INTO penggajian (karyawan_id, tanggal, gaji_pokok, tunjangan, potongan, gaji_bersih) VALUES (?, ?, ?, ?, ?, ?)");
$simpan->bind_param("isdddd", $id, $tanggal, $gaji_pokok, $tunjangan, $potongan, $gaji_bersih);
$simpan->execute();

$penggajian_id = $conn->insert_id;
$pembayaran = $conn->prepare(
    "INSERT INTO pembayaran_gaji (penggajian_id, metode) VALUES (?, ?)"
);
$pembayaran->bind_param("is", $penggajian_id, $metode);
$pembayaran->execute();

$conn->commit();

header("Location: index.php");
exit;
?>