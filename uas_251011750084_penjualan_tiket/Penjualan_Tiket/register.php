<?php
// register.php
session_start();
require_once "config/database.php";
require_once "classes/Auth.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->getConnection();
    $auth = new Auth($db);
    $res = $auth->register(
        $_POST['nama_lengkap'],
        $_POST['username'],
        $_POST['password'],
        $_POST['konfirmasi_password']
    );
    if ($res['status']) {
        header("Location: login.php?registered=1");
        exit();
    } else {
        $error = $res['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | ENHYPEN THE SIN : PARALLEL WORLD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <span class="subtitle-tag">THE SIN : PARALLEL WORLD</span>
            <h3 class="font-enhypen text-white fw-bold mb-1">REGISTRASI AKUN</h3>
            <p class="text-light opacity-75 small mb-0">Daftarkan identitas mahasiswa Anda</p>
        </div>
        <div class="auth-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small text-secondary">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Asmidar Giawa" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary">Username (Nama Mahasiswa) *</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: asmidar" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary">Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small text-secondary">Konfirmasi Password *</label>
                    <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-crimson w-100 py-2">
                    <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                <span class="small text-secondary">Sudah punya akun?</span>
                <a href="login.php" class="small text-danger fw-bold text-decoration-none ms-1">Login di sini</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
