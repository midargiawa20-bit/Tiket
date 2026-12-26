<?php
// anggota.php - Konten menu Data Member (terproteksi role admin)
if (isset($_POST['simpan_anggota'])) {
    wajibAdmin();
    $anggotaObj->create(
        $_POST['nama_lengkap'],
        $_POST['nim_identitas'],
        $_POST['email'],
        $_POST['no_telepon'],
        $_POST['status'],
        $_POST['tgl_daftar']
    );
    echo "<script>window.location='index.php?page=anggota';</script>";
    exit();
}

if (isset($_GET['hapus'])) {
    wajibAdmin();
    $anggotaObj->delete($_GET['hapus']);
    echo "<script>window.location='index.php?page=anggota';</script>";
    exit();
}

$keyword = $_GET['search'] ?? '';
$list = $anggotaObj->getAll($keyword);
?>

<div class="mb-4">
    <h2 class="font-enhypen text-white fw-bold mb-1">DATA MEMBER & PEMESAN</h2>
    <p class="text-secondary small mb-0">Kelola data member yang terdaftar pada sistem</p>
</div>

<div class="row g-4">
    <?php if (isAdmin()): ?>
        <div class="col-lg-4">
            <div class="parallel-card">
                <h5 class="text-white mb-3"><i class="bi bi-person-plus text-danger me-2"></i>Registrasi Member</h5>
                <form method="POST" action="index.php?page=anggota">
                    <div class="mb-2">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">NIM / No. Identitas</label>
                        <input type="text" name="nim_identitas" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak aktif">Tidak aktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Tanggal Daftar</label>
                        <input type="date" name="tgl_daftar" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <button type="submit" name="simpan_anggota" class="btn btn-crimson btn-sm w-100">Simpan Member</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div class="<?= isAdmin() ? 'col-lg-8' : 'col-12'; ?>">
        <div class="parallel-card">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                <h5 class="text-white mb-0">Daftar Member</h5>
                <form method="GET" action="index.php" class="d-flex gap-2">
                    <input type="hidden" name="page" value="anggota">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / NIM..." value="<?= htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-parallel align-middle">
                    <thead>
                        <tr>
                            <th>NIM / ID</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <?php if (isAdmin()): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($m = $list->fetch_assoc()): ?>
                        <tr>
                            <td class="text-danger fw-bold"><?= htmlspecialchars($m['nim_identitas']); ?></td>
                            <td><?= htmlspecialchars($m['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($m['email']); ?></td>
                            <td><?= htmlspecialchars($m['no_telepon']); ?></td>
                            <td>
                                <span class="badge <?= ($m['status'] == 'Aktif') ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?= $m['status']; ?>
                                </span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td>
                                    <a href="index.php?page=anggota&hapus=<?= $m['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus member ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
