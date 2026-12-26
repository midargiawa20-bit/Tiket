<?php
class Auth {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrasi User Baru dengan Validasi
    public function register($nama_lengkap, $username, $password, $konfirmasi) {
        $nama_lengkap = trim(htmlspecialchars($nama_lengkap));
        $username = trim(htmlspecialchars($username));

        if (empty($nama_lengkap) || empty($username) || empty($password)) {
            return ["status" => false, "message" => "Semua kolom wajib diisi!"];
        }
        if ($password !== $konfirmasi) {
            return ["status" => false, "message" => "Konfirmasi password tidak cocok!"];
        }
        if (strlen($password) < 6) {
            return ["status" => false, "message" => "Password minimal 6 karakter!"];
        }

        // buat cek username sudah dipakai atau belum
        $cek = $this->conn->prepare("SELECT id FROM " . $this->table . " WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            return ["status" => false, "message" => "Username sudah terdaftar, gunakan yang lain!"];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user'; // default akun baru adalah user
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama_lengkap, $username, $hashed_password, $role);

        if ($stmt->execute()) {
            return ["status" => true, "message" => "Registrasi berhasil! Silakan login."];
        }
        return ["status" => false, "message" => "Terjadi kesalahan saat menyimpan data."];
    }

    // Login User
    public function login($username, $password) {
        $username = trim(htmlspecialchars($username));
        // PERBAIKAN 1: Tambahkan kolom role di SELECT
        $stmt = $this->conn->prepare("SELECT id, nama_lengkap, username, password, role FROM " . $this->table . " WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['username'] = $user['username'];
                // PERBAIKAN 2: Simpan role ke dalam SESSION
                $_SESSION['role'] = $user['role'];
                return ["status" => true, "message" => "Login berhasil!"];
            }
        }
        return ["status" => false, "message" => "Username atau password salah!"];
    }
}
?>
