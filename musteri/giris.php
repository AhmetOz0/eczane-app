<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

// Zaten giriş yaptıysa ana sayfaya gönder
if (isset($_SESSION['musteri_id'])) {
    header('Location: /eczane/musteri/index.php');
    exit;
}

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = temizle($_POST['email']);
    $sifre = $_POST['sifre'];

    $stmt = $pdo->prepare("
        SELECT mh.*, m.ad_soyad 
        FROM musteri_hesaplar mh
        JOIN musteriler m ON mh.musteri_id = m.id
        WHERE mh.email = ? AND mh.aktif = 1
    ");
    $stmt->execute([$email]);
    $hesap = $stmt->fetch();

    if ($hesap && password_verify($sifre, $hesap['sifre'])) {
        $_SESSION['musteri_id'] = $hesap['musteri_id'];
        $_SESSION['musteri_ad'] = $hesap['ad_soyad'];
        $_SESSION['musteri_email'] = $hesap['email'];
        header('Location: /eczane/musteri/index.php');
        exit;
    } else {
        $hata = 'Email veya şifre hatalı!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Müşteri Girişi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #1a8754 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-capsule fs-1 text-success"></i>
                        <h4 class="fw-bold mt-2">EczaneApp</h4>
                        <p class="text-muted small">Müşteri Girişi</p>
                    </div>

                    <?php if ($hata): ?>
                        <div class="alert alert-danger py-2">
                            <i class="bi bi-exclamation-circle me-2"></i><?= $hata ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                       placeholder="ornek@email.com" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Şifre</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="sifre" class="form-control"
                                       placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <span class="text-muted small">Hesabın yok mu?</span>
                        <a href="/eczane/musteri/kayit.php" class="ms-1 small fw-semibold">Kayıt Ol</a>
                    </div>

                    <hr>
                    <div class="text-center">
                        <a href="/eczane/musteri/index.php" class="text-muted small">
                            <i class="bi bi-arrow-left me-1"></i>Giriş yapmadan devam et
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>