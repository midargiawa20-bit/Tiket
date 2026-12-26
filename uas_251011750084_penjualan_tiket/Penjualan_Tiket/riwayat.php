<?php
$nama_user = $_SESSION['nama_lengkap'] ?? '';
$keyword = $_GET['search'] ?? '';
$semua_tiket = $tiketObj->getAll($keyword);

// Filter hanya transaksi milik user yang sedang login
$riwayat = [];
while ($row = $semua_tiket->fetch_assoc()) {
    if (strtolower(trim($row['nama_pembeli'])) === strtolower(trim($nama_user))) {
        $riwayat[] = $row;
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="font-enhypen text-white fw-bold mb-1">TRANSAKSI & E-TICKET SAYA</h2>
        <p class="text-secondary small mb-0">Pantau status pembayaran dan cetak E-Ticket jika status sudah Lunas.</p>
    </div>
    <form method="GET" action="index.php" class="d-flex gap-2">
        <input type="hidden" name="page" value="riwayat">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Kode / Kategori..." value="<?= htmlspecialchars($keyword); ?>">
        <button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="parallel-card">
    <div class="table-responsive">
        <table class="table table-parallel align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Event & Kategori</th>
                    <th>Tanggal</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>E-Ticket</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat) > 0): ?>
                    <?php foreach ($riwayat as $row): ?>
                        <tr>
                            <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($row['kode_booking']); ?></span></td>
                            <td>
                                <div class="fw-semibold text-white"><?= htmlspecialchars($row['nama_event']); ?></div>
                                <small class="text-info"><?= htmlspecialchars($row['kategori_tiket']); ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['tgl_transaksi']); ?></td>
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
                                <span class="badge <?= $badge; ?>"><?= $row['status_bayar']; ?></span>
                            </td>
                            <td>
                                <?php if ($row['status_bayar'] === 'Lunas'): ?>
                                    <button class="btn btn-sm btn-success py-0 px-2" onclick="window.print()">
                                        <i class="bi bi-download me-1"></i> Unduh
                                    </button>
                                <?php else: ?>
                                    <span class="text-secondary small">Menunggu Lunas</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada transaksi atas nama <b><?= htmlspecialchars($nama_user); ?></b>.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
