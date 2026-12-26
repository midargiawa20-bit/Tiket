<?php
$current_page = $page ?? ($_GET['page'] ?? (isAdmin() ? 'dashboard' : 'beli_tiket'));
$page_titles = [
    'dashboard'  => 'Dashboard & Data Tiket',
    'anggota'    => 'Data Member & Pembeli',
    'laporan'    => 'Laporan Penjualan (PDF / Excel)',
    'beli_tiket' => 'Event & Pembelian Tiket',
    'riwayat'    => 'Transaksi & E-Ticket',
    'profil'     => 'Profil Saya',
];
$judul_halaman = $page_titles[$current_page] ?? 'ENHYPEN Ticket System';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman); ?> | ENHYPEN THE SIN : PARALLEL WORLD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        <!-- SIDEBAR SAMPING -->
        <aside class="col-md-3 col-lg-2 offcanvas-md offcanvas-start sidebar-enhypen d-flex flex-column" tabindex="-1" id="sidebarParallel" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header border-bottom border-danger border-opacity-25 d-md-none">
                <span class="font-enhypen text-danger fw-bold small" id="sidebarLabel">PARALLEL MENU</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarParallel"></button>
            </div>

            <div class="sidebar-brand text-center p-4 border-bottom border-light border-opacity-10">
                <span class="d-block text-danger text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 3px;">THE SIN : PARALLEL WORLD</span>
                <h4 class="font-enhypen text-white fw-bold mt-1 mb-0">ENHYPEN</h4>
                <small class="text-secondary" style="font-size: 0.75rem;">Ticket Dimension System</small>
            </div>

            <div class="px-3 py-2 border-bottom border-light border-opacity-10 small text-secondary" style="background: rgba(255,255,255,0.03);">
                <i class="bi bi-person-check-fill text-danger me-1"></i>
                Halo, <strong class="text-white"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Mahasiswa'); ?></strong>
            </div>

            <ul class="nav flex-column gap-2 px-2 py-3">
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a href="index.php?page=dashboard" class="nav-link <?= ($current_page == 'dashboard') ? 'active' : ''; ?>">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard &amp; Tiket
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=anggota" class="nav-link <?= ($current_page == 'anggota') ? 'active' : ''; ?>">
                            <i class="bi bi-people me-2"></i> Data Member
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=laporan" class="nav-link <?= ($current_page == 'laporan') ? 'active' : ''; ?>">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Laporan (PDF/Excel)
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="index.php?page=beli_tiket" class="nav-link <?= ($current_page == 'beli_tiket') ? 'active' : ''; ?>">
                            <i class="bi bi-ticket-perforated me-2"></i> Event &amp; Beli Tiket
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=riwayat" class="nav-link <?= ($current_page == 'riwayat') ? 'active' : ''; ?>">
                            <i class="bi bi-receipt-cutoff me-2"></i> Transaksi &amp; E-Ticket
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=profil" class="nav-link <?= ($current_page == 'profil') ? 'active' : ''; ?>">
                            <i class="bi bi-person-circle me-2"></i> Profil Saya
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item mt-3 pt-3 border-top border-secondary">
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <!-- INI AREA KONTEN UTAMA (SAMA UNTUK ADMIN & USER) -->
        <main class="col-md-9 col-lg-10 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom border-light border-opacity-10">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-light d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarParallel">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="badge bg-danger bg-opacity-75 text-uppercase">PARALLEL WORLD</span>
                    <span class="fw-semibold text-white"><?= htmlspecialchars($judul_halaman); ?></span>
                </div>
                <div class="small text-secondary">
                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y'); ?>
                </div>
            </header>

            <div class="p-4 flex-grow-1">
