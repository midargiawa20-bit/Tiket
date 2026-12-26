CREATE DATABASE IF NOT EXISTS uas_penjualan_tiket;
USE uas_penjualan_tiket;

-- Tabel Users untuk Login & Registrasi
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Anggota / Pembeli (Sesuai struktur classes/anggota.php)
CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nim_identitas VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    status ENUM('Aktif', 'Tidak aktif') DEFAULT 'Aktif',
    foto VARCHAR(255) DEFAULT 'default.png',
    tgl_daftar DATE NOT NULL
);

-- Tabel Penjualan Tiket (Ketentuan: Minimal 5 rows, baris pertama ID = NIM Mahasiswa)
CREATE TABLE tiket (
    id BIGINT PRIMARY KEY, -- Diisi manual agar baris pertama bisa menggunakan NIM Anda
    kode_booking VARCHAR(20) NOT NULL,
    nama_pembeli VARCHAR(100) NOT NULL,
    nama_event VARCHAR(150) NOT NULL,
    kategori_tiket ENUM('VIP Parallel', 'Crimson Zone', 'Silver Dimension', 'Regular') NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status_bayar ENUM('Lunas', 'Pending', 'Batal') DEFAULT 'Lunas',
    bukti_bayar VARCHAR(255) DEFAULT NULL,
    tgl_transaksi DATE NOT NULL
);

-- Insert 5 Data Awal Tiket (GANTI 241011700004 pada baris pertama dengan NIM Anda!)
INSERT INTO tiket (id, kode_booking, nama_pembeli, nama_event, kategori_tiket, jumlah, harga_satuan, total_harga, status_bayar, bukti_bayar, tgl_transaksi) VALUES
(241011700004, 'TIX-ENH001', 'Asmidar Giawa', 'ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD - JAKARTA', 'VIP Parallel', 1, 3500000, 3500000, 'Lunas', 'default.jpg', '2026-12-01'),
(241011700005, 'TIX-ENH002', 'Yang Jungwon', 'ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD - SEOUL', 'Crimson Zone', 2, 2800000, 5600000, 'Lunas', 'default.jpg', '2026-12-03'),
(241011700006, 'TIX-ENH003', 'Lee Heeseung', 'THE SIN : PARALLEL WORLD EXHIBITION', 'Silver Dimension', 1, 1500000, 1500000, 'Pending', 'default.jpg', '2026-12-05'),
(241011700007, 'TIX-ENH004', 'Park Sunghoon', 'ENHYPEN FANMEETING: DARK MOON NIGHT', 'VIP Parallel', 2, 3500000, 7000000, 'Lunas', 'default.jpg', '2026-12-10'),
(241011700008, 'TIX-ENH005', 'Nishimura Riki', 'ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD - TOKYO', 'Regular', 3, 1200000, 3600000, 'Batal', 'default.jpg', '2026-12-12');

-- Insert Data Awal Anggota
INSERT INTO anggota (nama_lengkap, nim_identitas, email, no_telepon, status, foto, tgl_daftar) VALUES
('Asmidar Giawa', '241011700004', 'asmidar@unpam.ac.id', '081234567890', 'Aktif', 'default.png', '2026-11-15'),
('Dwi Agustin', '241011700005', 'dwi@unpam.ac.id', '081234567891', 'Aktif', 'default.png', '2026-11-20'),
('Desi Lintang Sari', '241011700006', 'desi@unpam.ac.id', '081234567892', 'Tidak aktif', 'default.png', '2026-11-25');
