<?php
// profil.php - Halaman Profil Akun User
$nama = $_SESSION['nama_lengkap'] ?? '-';
$username = $_SESSION['username'] ?? '-';
$role = strtoupper($_SESSION['role'] ?? 'user');
?>

<div class="mb-4">
    <h2 class="font-enhypen text-white fw-bold mb-1">PROFIL SAYA</h2>
    <p class="text-secondary small mb-0">Informasi akun yang sedang aktif pada sistem.</p>
</div>

<div class="parallel-card" style="max-width: 600px;">
    <div class="mb-3">
        <label class="text-secondary small">Nama Lengkap</label>
        <div class="fs-5 text-white fw-semibold"><?= htmlspecialchars($nama); ?></div>
    </div>
    <div class="mb-3">
        <label class="text-secondary small">Username</label>
        <div class="fs-5 text-white"><?= htmlspecialchars($username); ?></div>
    </div>
    <div class="mb-4">
        <label class="text-secondary small">Hak Akses (Role)</label><br>
        <span class="badge bg-danger px-3 py-2"><?= htmlspecialchars($role); ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?page=riwayat" class="btn btn-outline-info btn-sm">
            <i class="bi bi-receipt me-1"></i> Lihat Riwayat Transaksi
        </a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
    </div>
</div>
