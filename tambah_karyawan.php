<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$nipInput = $_POST['nip'] ?? '';
$namaInput = $_POST['nama'] ?? '';
$jabatanInput = $_POST['jabatan'] ?? '';

if (!is_string($nipInput) || !is_string($namaInput) || !is_string($jabatanInput)) {
    exit("Data karyawan tidak valid.");
}

$nip      = trim($nipInput);
$nama     = trim($namaInput);
$jabatan  = trim($jabatanInput);
$gaji     = filter_var($_POST['gaji_pokok'] ?? null, FILTER_VALIDATE_FLOAT);
$tunjangan = filter_var($_POST['tunjangan'] ?? null, FILTER_VALIDATE_FLOAT);

if ($nip === '' || strlen($nip) > 20 || $nama === '' || $jabatan === ''
    || $gaji === false || $tunjangan === false || $gaji < 0 || $tunjangan < 0) {
    exit("Data karyawan tidak valid.");
}

$cek = $conn->prepare(
    "SELECT id FROM karyawan WHERE nip = ? LIMIT 1"
);
$cek->bind_param("s", $nip);
$cek->execute();

if ($cek->get_result()->fetch_assoc()) {
    header("Location: index.php?error=duplicate_nip");
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO karyawan (nip, nama, jabatan, gaji_pokok, tunjangan)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssdd", $nip, $nama, $jabatan, $gaji, $tunjangan);

try {
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() !== 1062) {
        throw $e;
    }

    header("Location: index.php?error=duplicate_nip");
    exit;
}

header("Location: index.php");
exit;
?>