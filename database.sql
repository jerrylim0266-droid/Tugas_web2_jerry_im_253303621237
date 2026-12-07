CREATE DATABASE IF NOT EXISTS db_penggajian;
USE db_penggajian;

CREATE TABLE IF NOT EXISTS karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL,
    potongan DECIMAL(15,2) NOT NULL,
    gaji_bersih DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (karyawan_id) 
        REFERENCES karyawan(id) 
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pembayaran_gaji (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penggajian_id INT NOT NULL UNIQUE,
    metode VARCHAR(20) NOT NULL,
    status ENUM('menunggu', 'dibayar') NOT NULL DEFAULT 'menunggu',
    referensi VARCHAR(100) DEFAULT NULL,
    dibayar_pada DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (penggajian_id)
        REFERENCES penggajian(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO karyawan (nip, nama, jabatan, gaji_pokok, tunjangan)
SELECT 'KRY-001', 'Andi Saputra', 'Manager', 7000000, 1500000
WHERE NOT EXISTS (
    SELECT 1 FROM karyawan WHERE nip = 'KRY-001'
        OR (nama = 'Andi Saputra' AND jabatan = 'Manager')
);

INSERT INTO karyawan (nip, nama, jabatan, gaji_pokok, tunjangan)
SELECT 'KRY-002', 'Budi Santoso', 'Staff Administrasi', 4000000, 500000
WHERE NOT EXISTS (
    SELECT 1 FROM karyawan WHERE nip = 'KRY-002'
        OR (nama = 'Budi Santoso' AND jabatan = 'Staff Administrasi')
);

INSERT INTO karyawan (nip, nama, jabatan, gaji_pokok, tunjangan)
SELECT 'KRY-003', 'Citra Dewi', 'Kasir', 3500000, 300000
WHERE NOT EXISTS (
    SELECT 1 FROM karyawan WHERE nip = 'KRY-003'
        OR (nama = 'Citra Dewi' AND jabatan = 'Kasir')
);