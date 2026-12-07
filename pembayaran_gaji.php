<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$aksi = $_POST['aksi'] ?? '';
$penggajian_id = filter_var($_POST['penggajian_id'] ?? null, FILTER_VALIDATE_INT);

if (!$penggajian_id) {
    exit("ID penggajian tidak valid.");
}

if (!is_string($aksi)) {
    exit("Aksi pembayaran tidak valid.");
}

$cek = $conn->prepare("SELECT id FROM penggajian WHERE id = ?");
$cek->bind_param("i", $penggajian_id);
$cek->execute();

if (!$cek->get_result()->fetch_assoc()) {
    exit("Data penggajian tidak ditemukan.");
}

if ($aksi === 'catat') {
    $metode = $_POST['metode'] ?? '';

    if (!is_string($metode) || !array_key_exists($metode, daftarMetodePembayaran())) {
        exit("Metode pembayaran tidak valid.");
    }

    $cek_pembayaran = $conn->prepare(
        "SELECT id FROM pembayaran_gaji WHERE penggajian_id = ?"
    );
    $cek_pembayaran->bind_param("i", $penggajian_id);
    $cek_pembayaran->execute();

    if ($cek_pembayaran->get_result()->fetch_assoc()) {
        exit("Metode pembayaran untuk gaji ini sudah dicatat.");
    }

    $simpan = $conn->prepare(
        "INSERT INTO pembayaran_gaji (penggajian_id, metode) VALUES (?, ?)"
    );
    $simpan->bind_param("is", $penggajian_id, $metode);
    $simpan->execute();
} elseif ($aksi === 'tandai_dibayar') {
    $referensi = $_POST['referensi'] ?? '';

    if (!is_string($referensi)) {
        exit("Nomor referensi tidak valid.");
    }

    $referensi = trim($referensi);

    if (strlen($referensi) > 100) {
        exit("Nomor referensi maksimal 100 karakter.");
    }

    $referensi = $referensi === '' ? null : $referensi;
    $perbarui = $conn->prepare(
        "UPDATE pembayaran_gaji
         SET status = 'dibayar', referensi = ?, dibayar_pada = CURRENT_TIMESTAMP
         WHERE penggajian_id = ? AND status = 'menunggu'"
    );
    $perbarui->bind_param("si", $referensi, $penggajian_id);
    $perbarui->execute();

    if ($perbarui->affected_rows !== 1) {
        exit("Pembayaran tidak ditemukan atau sudah ditandai dibayar.");
    }
} else {
    exit("Aksi pembayaran tidak valid.");
}

header("Location: index.php");
exit;
?>
