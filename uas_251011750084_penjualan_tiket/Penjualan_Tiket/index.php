<?php
require_once "includes/auth_check.php";
require_once "config/database.php";
require_once "classes/Tiket.php";
require_once "classes/Anggota.php";

$db = (new Database())->getConnection();
$tiketObj = new Tiket($db);
$anggotaObj = new Anggota($db);

// Tangkap export excel sebelum header HTML dikirim agar file .xls tidak corrupt
if (isset($_GET['page']) &&$_GET['page'] === 'laporan' && isset($_GET['export']) &&$_GET['export'] === 'excel') {
    $filter_kategori =$_GET['kategori'] ?? '';
    $filter_status =$_GET['status'] ?? '';
    $rows =$tiketObj->getAll('', $filter_kategori,$filter_status);

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Penjualan_Tiket_ENHYPEN_" . date('Ymd') . ".xls");
    echo "<table border='1'>
            <tr>
                <th>ID / NIM</th>
                <th>Kode Booking</th>
                <th>Nama Pembeli</th>
                <th>Nama Event</th>
                <th>Kategori Tiket</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Status Bayar</th>
                <th>Tanggal Transaksi</th>
            </tr>";
    while ($r =$rows->fetch_assoc()) {
        echo "<tr>
                <td>{$r['id']}</td>
                <td>{$r['kode_booking']}</td>
                <td>{$r['nama_pembeli']}</td>
                <td>{$r['nama_event']}</td>
                <td>{$r['kategori_tiket']}</td>
                <td>{$r['jumlah']}</td>
                <td>{$r['harga_satuan']}</td>
                <td>{$r['total_harga']}</td>
                <td>{$r['status_bayar']}</td>
                <td>{$r['tgl_transaksi']}</td>
              </tr>";
    }
    echo "</table>";
    exit();
}

// Daftar halaman yang diizinkan
$allowed_pages = ['dashboard', 'anggota', 'laporan'];
$page =$_GET['page'] ?? 'dashboard';
if (!in_array($page, $allowed_pages)) {$page = 'dashboard';
}

// Header & sidebar selalu dimuat sekali di sini
require_once "includes/header.php";
$default_page = isAdmin() ? 'dashboard' : 'beli_tiket';
$page = $_GET['page'] ?? $default_page;

// Header & sidebar selalu dimuat sekali di sini
require_once "includes/header.php";

// Konten menu berganti sesuai hak akses & klik sidebar
switch ($page) {
    // --- HALAMAN ADMIN ---
    case 'anggota':
        wajibAdmin();
        require_once "anggota.php";
        break;
    case 'laporan':
        wajibAdmin();
        require_once "laporan.php";
        break;
    case 'dashboard':
        if (isAdmin()) {
            require_once "dashboard.php";
        } else {
            require_once "beli_tiket.php";
        }
        break;

    // --- HALAMAN USER ---
    case 'beli_tiket':
        require_once "beli_tiket.php";
        break;
    case 'riwayat':
        require_once "riwayat.php";
        break;
    case 'profil':
        require_once "profil.php";
        break;

    default:
        require_once isAdmin() ? "dashboard.php" : "beli_tiket.php";
        break;
}

require_once "includes/footer.php";

