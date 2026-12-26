<?php
$filter_kategori = $_GET['kategori'] ?? '';
$filter_status = $_GET['status'] ?? '';
$data_laporan = $tiketObj->getAll('', $filter_kategori, $filter_status);

$rows = [];
$total_lunas = 0;
$total_pending = 0;
$total_batal = 0;
$nominal_lunas = 0;
$nominal_pending = 0;
$nominal_batal = 0;

while ($r = $data_laporan->fetch_assoc()) {
    $rows[] = $r;
    $status = $r['status_bayar'] ?? 'Pending';
    $nominal = (int) ($r['total_harga'] ?? 0);

    if ($status === 'Lunas') {
        $total_lunas++;
        $nominal_lunas += $nominal;
    } elseif ($status === 'Pending') {
        $total_pending++;
        $nominal_pending += $nominal;
    } else {
        $total_batal++;
        $nominal_batal += $nominal;
    }
}
?>

<style>
@media print {
    .no-print, aside, header, footer, .sidebar-enhypen {
        display: none !important;
    }
    main, .col-md-9, .col-lg-10 {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    body, .parallel-card, .table, .table td, .table th {
        background: #ffffff !important;
        color: #111111 !important;
        border-color: #333333 !important;
        font-size: 11px !important;
    }
    .table-responsive {
        overflow: visible !important;
    }
    .badge {
        border: 1px solid #333333 !important;
        color: #111111 !important;
        background: #f2f2f2 !important;
    }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h2 class="font-enhypen text-white fw-bold mb-1">LAPORAN PENJUALAN TIKET</h2>
        <p class="text-secondary small mb-0">Filter data berdasarkan kategori &amp; status, lalu export ke PDF atau Excel</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </button>
        <a href="index.php?page=laporan&export=excel&kategori=<?= urlencode($filter_kategori); ?>&status=<?= urlencode($filter_status); ?>" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

<div class="parallel-card mb-4 no-print">
    <form method="GET" action="index.php" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="laporan">
        <div class="col-md-4">
            <label class="form-label small text-secondary">Kategori Tiket</label>
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php foreach (['VIP Parallel', 'Crimson Zone', 'Silver Dimension', 'Regular'] as $k): ?>
                    <option value="<?= $k; ?>" <?= ($filter_kategori == $k) ? 'selected' : ''; ?>><?= $k; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small text-secondary">Status Pembayaran</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Lunas" <?= ($filter_status == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                <option value="Pending" <?= ($filter_status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Batal" <?= ($filter_status == 'Batal') ? 'selected' : ''; ?>>Batal</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-crimson w-100">
                <i class="bi bi-funnel me-1"></i> Filter Laporan
            </button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="parallel-card border-success">
            <div class="small text-secondary">Lunas (Terverifikasi)</div>
            <div class="h5 fw-bold text-success mb-0"><?= $total_lunas; ?> transaksi</div>
            <div class="small">Rp <?= number_format($nominal_lunas, 0, ',', '.'); ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="parallel-card border-warning">
            <div class="small text-secondary">Pending (Menunggu ACC)</div>
            <div class="h5 fw-bold text-warning mb-0"><?= $total_pending; ?> transaksi</div>
            <div class="small">Rp <?= number_format($nominal_pending, 0, ',', '.'); ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="parallel-card border-danger">
            <div class="small text-secondary">Batal</div>
            <div class="h5 fw-bold text-danger mb-0"><?= $total_batal; ?> transaksi</div>
            <div class="small">Rp <?= number_format($nominal_batal, 0, ',', '.'); ?></div>
        </div>
    </div>
</div>

<div class="parallel-card">
    <div class="mb-3">
        <h5 class="text-white mb-0">
            Rekap Data Penjualan Tiket
            <span class="badge bg-danger ms-2"><?= count($rows); ?> records</span>
            <?php if (!empty($filter_status)): ?>
                <span class="badge bg-secondary ms-1">Filter: <?= htmlspecialchars($filter_status); ?></span>
            <?php endif; ?>
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-parallel align-middle">
            <thead>
                <tr>
                    <th>ID / NIM</th>
                    <th>Kode Booking</th>
                    <th>Nama Pembeli</th>
                    <th>Event</th>
                    <th>Kategori</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) > 0): ?>
                    <?php foreach ($rows as $row): ?>
                        <?php
                        $status = $row['status_bayar'] ?? 'Pending';
                        $badge = ($status === 'Lunas') ? 'bg-success' : (($status === 'Pending') ? 'bg-warning text-dark' : 'bg-danger');
                        ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['id']); ?></td>
                            <td><?= htmlspecialchars($row['kode_booking']); ?></td>
                            <td><?= htmlspecialchars($row['nama_pembeli']); ?></td>
                            <td><?= htmlspecialchars($row['nama_event']); ?></td>
                            <td><?= htmlspecialchars($row['kategori_tiket']); ?></td>
                            <td><?= (int) $row['jumlah']; ?></td>
                            <td>Rp <?= number_format((int) $row['total_harga'], 0, ',', '.'); ?></td>
                            <td><span class="badge <?= $badge; ?>"><?= htmlspecialchars($status); ?></span></td>
                            <td><?= date('d-m-Y', strtotime($row['tgl_transaksi'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center text-secondary py-4">Tidak ada data sesuai filter.</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-end fw-bold">Total Pendapatan (Status Lunas):</td>
                    <td colspan="3" class="fw-bold text-success">Rp <?= number_format($nominal_lunas, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td colspan="6" class="text-end text-warning">Total Menunggu Verifikasi (Status Pending):</td>
                    <td colspan="3" class="text-warning">Rp <?= number_format($nominal_pending, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
