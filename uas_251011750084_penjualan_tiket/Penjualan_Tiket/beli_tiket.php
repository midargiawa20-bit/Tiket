<?php
// beli_tiket.php - Halaman Daftar Event & Pembelian Tiket Self-Service (User)
$pesan = "";
$tipe_pesan = "success";

if (isset($_POST['beli_tiket'])) {
    $post_data = $_POST;
    $post_data['status_bayar'] = 'Pending';
    $post_data['nama_pembeli'] = $_SESSION['nama_lengkap'] ?? ($post_data['nama_pembeli'] ?? '');

    $res = $tiketObj->create($post_data, $_FILES['bukti_bayar']);
    $pesan = $res['message'];
    $tipe_pesan = $res['status'] ? "success" : "danger";
}

$events = [
    [
        "nama" => "ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD",
        "kategori" => "VIP Parallel",
        "harga" => 3500000,
        "fasilitas" => "Soundcheck, Lanyard Eksklusif, Front Row Standing"
    ],
    [
        "nama" => "ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD",
        "kategori" => "Crimson Zone",
        "harga" => 2500000,
        "fasilitas" => "Area Tengah Depan, Photocard Official"
    ],
    [
        "nama" => "ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD",
        "kategori" => "Silver Dimension",
        "harga" => 1750000,
        "fasilitas" => "Numbered Seating Tribune, Poster Event"
    ],
    [
        "nama" => "ENHYPEN WORLD TOUR: THE SIN PARALLEL WORLD",
        "kategori" => "Regular",
        "harga" => 1100000,
        "fasilitas" => "General Seating Area"
    ]
];

$cari = trim(strtolower($_GET['cari'] ?? ''));
if ($cari !== '') {
    $events = array_filter($events, function ($e) use ($cari) {
        return strpos(strtolower($e['kategori']), $cari) !== false
            || strpos(strtolower($e['fasilitas']), $cari) !== false
            || strpos(strtolower($e['nama']), $cari) !== false;
    });
}
?>

<div class="w-100" style="min-width: 0; flex: 1 1 auto;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="font-enhypen text-white fw-bold mb-1">EVENT &amp; PEMBELIAN TIKET</h3>
            <p class="text-secondary small mb-0">Pilih kategori tiket, isi data, lalu upload bukti transfer.</p>
        </div>
        <span class="badge bg-secondary px-3 py-2">
            Role: <?= strtoupper(htmlspecialchars($_SESSION['role'] ?? 'user')); ?>
        </span>
    </div>

    <?php if (!empty($pesan)): ?>
        <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show" role="alert">
            <?= $pesan; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="GET" action="index.php" class="d-flex gap-2 mb-4">
        <input type="hidden" name="page" value="beli_tiket">
        <input type="text" name="cari" class="form-control" placeholder="Cari VIP, Crimson, Silver, Regular..." value="<?= htmlspecialchars($_GET['cari'] ?? ''); ?>">
        <button type="submit" class="btn btn-crimson text-nowrap"><i class="bi bi-search me-1"></i> Cari</button>
        <?php if (!empty($_GET['cari'])): ?>
            <a href="index.php?page=beli_tiket" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="row g-3">
        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $idx => $ev): ?>
                <div class="col-12 col-md-6">
                    <div class="parallel-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-danger mb-2"><?= htmlspecialchars($ev['kategori']); ?></span>
                            <h6 class="text-white fw-bold mb-1"><?= htmlspecialchars($ev['nama']); ?></h6>
                            <p class="text-secondary small mb-3"><?= htmlspecialchars($ev['fasilitas']); ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary">
                            <span class="text-info fw-bold">Rp <?= number_format($ev['harga'], 0, ',', '.'); ?></span>
                            <button type="button" class="btn btn-sm btn-crimson" data-bs-toggle="modal" data-bs-target="#modalBeli<?= $idx; ?>">
                                <i class="bi bi-bag-plus me-1"></i> Beli
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalBeli<?= $idx; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content bg-dark text-light border-danger">
                            <form method="POST" action="index.php?page=beli_tiket" enctype="multipart/form-data">
                                <div class="modal-header border-secondary">
                                    <h5 class="modal-title font-enhypen">Form Pemesanan - <?= htmlspecialchars($ev['kategori']); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small">ID / NIM Pemesan *</label>
                                        <input type="number" name="id" class="form-control" placeholder="Contoh: 251011750084" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Kode Booking *</label>
                                        <input type="text" name="kode_booking" class="form-control" value="TIX-ENH<?= rand(100,999); ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Nama Pembeli</label>
                                        <input type="text" name="nama_pembeli" class="form-control" value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Kategori Tiket</label>
                                        <input type="text" name="kategori_tiket" class="form-control" value="<?= htmlspecialchars($ev['kategori']); ?>" readonly>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small">Nama Event</label>
                                        <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($ev['nama']); ?>" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Jumlah Tiket *</label>
                                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Harga Satuan (Rp)</label>
                                        <input type="number" name="harga_satuan" class="form-control" value="<?= $ev['harga']; ?>" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Tanggal Transaksi *</label>
                                        <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small">Upload Bukti Pembayaran (JPG/PNG max 2MB) *</label>
                                        <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                                        <small class="text-warning">Status awal otomatis <b>Pending</b> sampai diverifikasi Admin.</small>
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="submit" name="beli_tiket" class="btn btn-crimson">Kirim Pesanan &amp; Bukti Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="parallel-card text-center text-secondary py-4">Kategori event tidak ditemukan.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
