<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once "config/database.php";
require_once "classes/Auth.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->getConnection();
    $auth = new Auth($db);
    $res = $auth->login($_POST['username'], $_POST['password']);
    if ($res['status']) {
        header("Location: index.php");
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
    <title>Login | ENHYPEN THE SIN : PARALLEL WORLD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <span class="subtitle-tag">THE SIN : PARALLEL WORLD</span>
            <h3 class="font-enhypen text-white fw-bold mb-1">TICKET PORTAL</h3>
            <p class="text-light opacity-75 small mb-0">Silakan login untuk memasuki dimensi</p>
        </div>
        <div class="auth-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= $error; ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success py-2 small">Registrasi berhasil! Silakan login.</div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small text-secondary"><i class="bi bi-person-fill text-danger me-1"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary"><i class="bi bi-lock-fill text-danger me-1"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="ingatSaya">
                    <label class="form-check-label small text-secondary" for="ingatSaya">Ingat saya di dimensi ini</label>
                </div>
                <button type="submit" class="btn btn-crimson w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                <span class="small text-secondary">Belum punya akun?</span>
                <a href="register.php" class="small text-danger fw-bold text-decoration-none ms-1">Registrasi</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
