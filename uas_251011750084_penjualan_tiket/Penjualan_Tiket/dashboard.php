<?php
// dashboard.php - Konten menu Dashboard & CRUD Tiket (terproteksi role admin + self-service user)
$pesan = "";
$tipe_pesan = "success";

// Proses Tambah Tiket (khusus admin)
if (isset($_POST['tambah_tiket'])) {
    wajibAdmin();
    $res = $tiketObj->create($_POST, $_FILES['bukti_bayar']);
    $pesan = $res['message'];
    $tipe_pesan = $res['status'] ? "success" : "danger";
}

// Proses Update Tiket (khusus admin)
if (isset($_POST['update_tiket'])) {
    wajibAdmin();
    $res = $tiketObj->update($_POST['id_lama'], $_POST, $_FILES['bukti_bayar']);
    $pesan = $res['message'];
    $tipe_pesan = $res['status'] ? "success" : "danger";
}

// Proses Hapus Tiket (khusus admin)
if (isset($_GET['hapus'])) {
    wajibAdmin();
    if ($tiketObj->delete($_GET['hapus'])) {
        $pesan = "Data tiket berhasil dihapus!";
        $tipe_pesan = "warning";
    }
}

// Proses Beli Tiket Self-Service (user & admin, status dikunci Pending)
if (isset($_POST['beli_tiket'])) {
    $post_data = $_POST;
    $post_data['status_bayar'] = 'Pending';
    $post_data['nama_pembeli'] = $_SESSION['nama_lengkap'] ?? ($post_data['nama_pembeli'] ?? '');

    $res = $tiketObj->create($post_data, $_FILES['bukti_bayar']);
    $pesan = $res['message'];
    $tipe_pesan = $res['status'] ? "success" : "danger";
}

$keyword = $_GET['search'] ?? '';
$data_tiket = $tiketObj->getAll($keyword);
$stats = $tiketObj->getStats();
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="font-enhypen text-white fw-bold mb-1">DATA PENJUALAN TIKET</h2>
    </div>
    <span class="badge <?= isAdmin() ? 'bg-danger' : 'bg-secondary'; ?> px-3 py-2">
        Role: <?= strtoupper(htmlspecialchars($_SESSION['role'] ?? 'user')); ?>
    </span>
</div>

<?php if (!empty($pesan)): ?>
    <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show" role="alert">
        <?= $pesan; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- KARTU STATISTIK BOOTSTRAP -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-crimson h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0"><?= $stats['total_transaksi']; ?></h3>
                    <small class="opacity-75">Total Transaksi</small>
                </div>
                <i class="bi bi-receipt fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-void h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0"><?= $stats['tiket_terjual']; ?></h3>
                    <small class="opacity-75">Tiket Lunas</small>
                </div>
                <i class="bi bi-ticket-detailed fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-emerald h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Rp <?= number_format($stats['pendapatan'], 0, ',', '.'); ?></h5>
                    <small class="opacity-75">Pendapatan</small>
                </div>
                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-silver h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0"><?= $stats['pending']; ?></h3>
                    <small class="opacity-75">Pending</small>
                </div>
                <i class="bi bi-hourglass-split fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- TABEL DATA TIKET & PENCARIAN -->
<div class="parallel-card">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
        <h5 class="mb-0 text-white"><i class="bi bi-list-stars text-danger me-2"></i>Data Penjualan Tiket</h5>

        <div class="d-flex flex-wrap gap-2">
            <form method="GET" action="index.php" class="d-flex gap-2">
                <input type="hidden" name="page" value="dashboard">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari NIM / Kode / Pembeli..." value="<?= htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-search"></i></button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php?page=dashboard" class="btn btn-sm btn-secondary">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (isAdmin()): ?>
                <button type="button" class="btn btn-sm btn-crimson" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Tiket
                </button>
            <?php else: ?>
                <button type="button" class="btn btn-sm btn-crimson" data-bs-toggle="modal" data-bs-target="#modalBeli">
                    <i class="bi bi-bag-plus me-1"></i> Beli Tiket
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-parallel align-middle">
            <thead>
                <tr>
                    <th>ID / NIM</th>
                    <th>Kode</th>
                    <th>Pembeli</th>
                    <th>Event &amp; Kategori</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <?php if (isAdmin()): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $colspan = isAdmin() ? 9 : 8; ?>
                <?php if ($data_tiket->num_rows > 0): ?>
                    <?php while ($row = $data_tiket->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold text-danger"><?= $row['id']; ?></td>
                            <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($row['kode_booking']); ?></span></td>
                            <td><?= htmlspecialchars($row['nama_pembeli']); ?></td>
                            <td>
                                <div class="fw-semibold text-white"><?= htmlspecialchars($row['nama_event']); ?></div>
                                <small class="text-info"><?= htmlspecialchars($row['kategori_tiket']); ?></small>
                            </td>
                            <td><?= $row['jumlah']; ?></td>
                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if (!empty($row['bukti_bayar']) && file_exists("assets/uploads/" . $row['bukti_bayar'])): ?>
                                    <a href="assets/uploads/<?= $row['bukti_bayar']; ?>" target="_blank" class="btn btn-sm btn-outline-info py-0 px-2">Lihat</a>
                                <?php else: ?>
                                    <span class="text-secondary small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge = ($row['status_bayar'] == 'Lunas') ? 'bg-success' : (($row['status_bayar'] == 'Pending') ? 'bg-warning text-dark' : 'bg-danger');
                                ?>
                                <span class="badge <?= $badge; ?>"><?= htmlspecialchars($row['status_bayar']); ?></span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id']; ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="index.php?page=dashboard&hapus=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data tiket ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>

                        <?php if (isAdmin()): ?>
                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content bg-dark text-light border-danger">
                                        <form method="POST" action="index.php?page=dashboard" enctype="multipart/form-data">
                                            <div class="modal-header border-secondary">
                                                <h5 class="modal-title font-enhypen">Edit Data Tiket #<?= $row['id']; ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body row g-3">
                                                <input type="hidden" name="id_lama" value="<?= $row['id']; ?>">
                                                <div class="col-md-6">
                                                    <label class="form-label small">Kode Booking</label>
                                                    <input type="text" name="kode_booking" class="form-control" value="<?= htmlspecialchars($row['kode_booking']); ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Nama Pembeli</label>
                                                    <input type="text" name="nama_pembeli" class="form-control" value="<?= htmlspecialchars($row['nama_pembeli']); ?>" required>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="form-label small">Nama Event</label>
                                                    <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($row['nama_event']); ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small">Kategori Tiket</label>
                                                    <select name="kategori_tiket" class="form-select">
                                                        <?php foreach (['VIP Parallel', 'Crimson Zone', 'Silver Dimension', 'Regular'] as $kat): ?>
                                                            <option value="<?= $kat; ?>" <?= ($row['kategori_tiket'] == $kat) ? 'selected' : ''; ?>><?= $kat; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small">Jumlah</label>
                                                    <input type="number" name="jumlah" class="form-control" value="<?= $row['jumlah']; ?>" min="1" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small">Harga Satuan (Rp)</label>
                                                    <input type="number" name="harga_satuan" class="form-control" value="<?= $row['harga_satuan']; ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small">Status Pembayaran</label>
                                                    <select name="status_bayar" class="form-select">
                                                        <option value="Lunas" <?= ($row['status_bayar'] == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                                                        <option value="Pending" <?= ($row['status_bayar'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Batal" <?= ($row['status_bayar'] == 'Batal') ? 'selected' : ''; ?>>Batal</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Tanggal Transaksi</label>
                                                    <input type="date" name="tgl_transaksi" class="form-control" value="<?= $row['tgl_transaksi']; ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small">Ganti Bukti Bayar (Opsional)</label>
                                                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="submit" name="update_tiket" class="btn btn-crimson">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="<?= $colspan; ?>" class="text-center text-secondary py-4">Belum ada data tiket.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div><!-- /.parallel-card -->

<?php if (isAdmin()): ?>
    <!-- MODAL TAMBAH TIKET (ADMIN) -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark text-light border-danger">
                <form method="POST" action="index.php?page=dashboard" enctype="multipart/form-data">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title font-enhypen">Tambah Data Tiket</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">ID / NIM</label>
                            <input type="number" name="id" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kode Booking</label>
                            <input type="text" name="kode_booking" class="form-control" value="TIX-ENH<?= rand(100,999); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Nama Pembeli</label>
                            <input type="text" name="nama_pembeli" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kategori Tiket</label>
                            <select name="kategori_tiket" class="form-select">
                                <option value="VIP Parallel">VIP Parallel</option>
                                <option value="Crimson Zone">Crimson Zone</option>
                                <option value="Silver Dimension">Silver Dimension</option>
                                <option value="Regular">Regular</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" value="ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_satuan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Status Pembayaran</label>
                            <select name="status_bayar" class="form-select">
                                <option value="Pending">Pending</option>
                                <option value="Lunas">Lunas</option>
                                <option value="Batal">Batal</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Transaksi</label>
                            <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Bukti Bayar (Opsional)</label>
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="submit" name="tambah_tiket" class="btn btn-crimson">Simpan Tiket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- MODAL BELI TIKET (USER) -->
    <div class="modal fade" id="modalBeli" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark text-light border-danger">
                <form method="POST" action="index.php?page=dashboard" enctype="multipart/form-data">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title font-enhypen">Beli Tiket</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">ID / NIM</label>
                            <input type="number" name="id" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kode Booking</label>
                            <input type="text" name="kode_booking" class="form-control" value="TIX-ENH<?= rand(100,999); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Nama Pembeli</label>
                            <input type="text" name="nama_pembeli" class="form-control" value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kategori Tiket</label>
                            <select name="kategori_tiket" class="form-select">
                                <option value="VIP Parallel">VIP Parallel</option>
                                <option value="Crimson Zone">Crimson Zone</option>
                                <option value="Silver Dimension">Silver Dimension</option>
                                <option value="Regular">Regular</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" value="ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_satuan" class="form-control" value="1750000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Tanggal Transaksi</label>
                            <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Bukti Bayar *</label>
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="submit" name="beli_tiket" class="btn btn-crimson">Kirim Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
