<?php
class Tiket {
    private $conn;
    private $table = "tiket";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read + Searching + Filter Laporan
    public function getAll($keyword = '', $kategori = '', $status = '') {
        $sql = "SELECT * FROM " . $this->table . " WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($keyword)) {
            $sql .= " AND (id LIKE ? OR kode_booking LIKE ? OR nama_pembeli LIKE ? OR nama_event LIKE ?)";
            $like = "%$keyword%";
            $params = array_merge($params, [$like, $like, $like, $like]);
            $types .= "ssss";
        }
        if (!empty($kategori)) {
            $sql .= " AND kategori_tiket = ?";
            $params[] = $kategori;
            $types .= "s";
        }
        if (!empty($status)) {
            $sql .= " AND status_bayar = ?";
            $params[] = $status;
            $types .= "s";
        }

        $sql .= " ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result();
    }

    // Ambil 1 data berdasarkan ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Validasi & Upload File Bukti Bayar
    private function uploadBukti($file) {
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ["status" => true, "filename" => "default.jpg"];
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            return ["status" => false, "message" => "Format file harus JPG, JPEG, PNG, atau WEBP!"];
        }
        if ($file['size'] > 2097152) { // Maksimal 2MB
            return ["status" => false, "message" => "Ukuran file maksimal 2MB!"];
        }

        if (!is_dir("assets/uploads")) {
            mkdir("assets/uploads", 0777, true);
        }

        $newName = "TIX_" . time() . "_" . rand(100, 999) . "." . $ext;
        if (move_uploaded_file($file['tmp_name'], "assets/uploads/" . $newName)) {
            return ["status" => true, "filename" => $newName];
        }
        return ["status" => false, "message" => "Gagal mengupload file bukti!"];
    }

    // Create Tiket
    public function create($data, $file) {
        if (empty($data['id']) || empty($data['nama_pembeli']) || empty($data['nama_event']) || $data['jumlah'] <= 0) {
            return ["status" => false, "message" => "Pastikan ID/NIM, Nama Pembeli, Event, dan Jumlah terisi valid!"];
        }

        $upload = $this->uploadBukti($file);
        if (!$upload['status']) {
            return $upload;
        }

        $total_harga = $data['jumlah'] * $data['harga_satuan'];
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (id, kode_booking, nama_pembeli, nama_event, kategori_tiket, jumlah, harga_satuan, total_harga, status_bayar, bukti_bayar, tgl_transaksi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "issssiddsss",
            $data['id'],
            $data['kode_booking'],
            $data['nama_pembeli'],
            $data['nama_event'],
            $data['kategori_tiket'],
            $data['jumlah'],
            $data['harga_satuan'],
            $total_harga,
            $data['status_bayar'],
            $upload['filename'],
            $data['tgl_transaksi']
        );

        if ($stmt->execute()) {
            return ["status" => true, "message" => "Transaksi tiket berhasil ditambahkan!"];
        }
        return ["status" => false, "message" => "Gagal menyimpan data (Pastikan ID tidak duplikat): " . $stmt->error];
    }

    // Update Tiket
    public function update($id, $data, $file) {
        $existing = $this->getById($id);
        $filename = $existing['bukti_bayar'];

        if (isset($file) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->uploadBukti($file);
            if (!$upload['status']) return $upload;
            $filename = $upload['filename'];
        }

        $total_harga = $data['jumlah'] * $data['harga_satuan'];
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET kode_booking=?, nama_pembeli=?, nama_event=?, kategori_tiket=?, jumlah=?, harga_satuan=?, total_harga=?, status_bayar=?, bukti_bayar=?, tgl_transaksi=? WHERE id=?");
        $stmt->bind_param(
            "ssssiddsssi",
            $data['kode_booking'],
            $data['nama_pembeli'],
            $data['nama_event'],
            $data['kategori_tiket'],
            $data['jumlah'],
            $data['harga_satuan'],
            $total_harga,
            $data['status_bayar'],
            $filename,
            $data['tgl_transaksi'],
            $id
        );

        if ($stmt->execute()) {
            return ["status" => true, "message" => "Data tiket berhasil diperbarui!"];
        }
        return ["status" => false, "message" => "Gagal memperbarui data!"];
    }

    // Delete Tiket
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Statistik untuk Dashboard
    public function getStats() {
        $stats = [
            'total_transaksi' => 0,
            'tiket_terjual' => 0,
            'pendapatan' => 0,
            'pending' => 0
        ];
        $res = $this->conn->query("SELECT 
            COUNT(*) as total_transaksi,
            COALESCE(SUM(CASE WHEN status_bayar='Lunas' THEN jumlah ELSE 0 END), 0) as tiket_terjual,
            COALESCE(SUM(CASE WHEN status_bayar='Lunas' THEN total_harga ELSE 0 END), 0) as pendapatan,
            COUNT(CASE WHEN status_bayar='Pending' THEN 1 END) as pending
            FROM " . $this->table);
        if ($row = $res->fetch_assoc()) {
            $stats = $row;
        }
        return $stats;
    }
}
?>
