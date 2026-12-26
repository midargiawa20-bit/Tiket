<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "uas_penjualan_tiket";
    private $username = "root";
    private $password = "";
    public $conn;

    // Method untuk mendapatkan koneksi database
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            if ($this->conn->connect_error) {
                throw new Exception("Koneksi gagal: " . $this->conn->connect_error);
            }
            $this->conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Error Database: " . $e->getMessage());
        }
        return $this->conn;
    }
}
?>
