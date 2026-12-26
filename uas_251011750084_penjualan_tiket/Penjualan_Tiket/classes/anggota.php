<?php
// classes/Anggota.php
class Anggota {
    private $conn;
    private $table = "anggota";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($keyword = '') {
        if (!empty($keyword)) {
            $like = "%$keyword%";
            $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE nama_lengkap LIKE ? OR nim_identitas LIKE ? OR email LIKE ? ORDER BY id DESC");
            $stmt->bind_param("sss", $like, $like, $like);
            $stmt->execute();
            return $stmt->get_result();
        }
        return $this->conn->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
    }

    public function create($nama, $nim, $email, $telp, $status, $tgl) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (nama_lengkap, nim_identitas, email, no_telepon, status, tgl_daftar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama, $nim, $email, $telp, $status, $tgl);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
