<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';

if (isset($_SESSION['kullanici_id'])) {
    header('Location: /eczane/panel/dashboard.php');
    exit;
}
if (isset($_SESSION['musteri_id'])) {
    header('Location: /eczane/musteri/index.php');
    exit;
}

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = temizle($_POST['email']);
    $sifre = $_POST['sifre'];

    $stmt = $pdo->prepare("SELECT * FROM kullanicilar WHERE email = ? AND aktif = 1");
    $stmt->execute([$email]);
    $kullanici = $stmt->fetch();

    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['ad_soyad'] = $kullanici['ad_soyad'];
        $_SESSION['rol'] = $kullanici['rol'];
        header('Location: /eczane/panel/dashboard.php');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT mh.*, m.ad_soyad 
        FROM musteri_hesaplar mh
        JOIN musteriler m ON mh.musteri_id = m.id
        WHERE mh.email = ? AND mh.aktif = 1
    ");
    $stmt->execute([$email]);
    $musteri = $stmt->fetch();

    if ($musteri && password_verify($sifre, $musteri['sifre'])) {
        $_SESSION['musteri_id'] = $musteri['musteri_id'];
        $_SESSION['musteri_ad'] = $musteri['ad_soyad'];
        $_SESSION['musteri_email'] = $musteri['email'];
        header('Location: /eczane/musteri/index.php');
        exit;
    }

    $hata = 'Email veya şifre hatalı!';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Giriş</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            background: #f0f7f4;
        }
        .sol-panel {
            background: linear-gradient(135deg, #1a8754 0%, #0d6efd 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: white;
        }
        .sol-panel h2 { font-weight: 800; font-size: 2rem; }
        .sol-panel p { opacity: 0.85; font-size: 1.05rem; }
        .ozellik { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .ozellik-icon { width: 44px; height: 44px; background: rgba(255,255,255,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .sag-panel { display: flex; align-items: center; justify-content: center; padding: 40px; }
        .login-kart { background: white; border-radius: 24px; padding: 48px 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); width: 100%; max-width: 420px; }
        .logo-circle { width: 64px; height: 64px; background: linear-gradient(135deg, #1a8754, #0d6efd); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1.5px solid #e8e8e8; font-size: 0.95rem; }
        .form-control:focus { border-color: #1a8754; box-shadow: 0 0 0 3px rgba(26,135,84,0.1); }
        .input-group-text { border-radius: 12px 0 0 12px; border: 1.5px solid #e8e8e8; border-right: none; background: #f8f9fa; }
        .input-group .form-control { border-radius: 0 12px 12px 0; }
        .btn-giris { background: linear-gradient(135deg, #1a8754, #0d6efd); border: none; border-radius: 12px; padding: 13px; font-weight: 700; font-size: 1rem; color: white; width: 100%; transition: opacity 0.2s; }
        .btn-giris:hover { opacity: 0.9; color: white; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        <!-- SOL PANEL -->
        <div class="col-lg-6 sol-panel d-none d-lg-flex">
            <div style="max-width: 400px;">
                <div class="mb-4">
                    <i class="bi bi-capsule" style="font-size: 3rem;"></i>
                </div>
                <h2 class="mb-3">EczaneApp</h2>
                <p class="mb-5">Eczanenizi dijital ortama taşıyın. Stok, satış ve müşteri yönetimi tek platformda.</p>

                <div class="ozellik">
                    <div class="ozellik-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="fw-bold">Stok Yönetimi</div>
                        <div style="opacity:0.75; font-size:0.9rem">Anlık stok takibi ve uyarıları</div>
                    </div>
                </div>
                <div class="ozellik">
                    <div class="ozellik-icon"><i class="bi bi-cart-check"></i></div>
                    <div>
                        <div class="fw-bold">Online Sipariş</div>
                        <div style="opacity:0.75; font-size:0.9rem">Müşteriler 7/24 sipariş verebilir</div>
                    </div>
                </div>
                <div class="ozellik">
                    <div class="ozellik-icon"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <div class="fw-bold">Kar & Ciro Takibi</div>
                        <div style="opacity:0.75; font-size:0.9rem">Detaylı satış raporları</div>
                    </div>
                </div>
                <div class="ozellik">
                    <div class="ozellik-icon"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="fw-bold">Müşteri Yönetimi</div>
                        <div style="opacity:0.75; font-size:0.9rem">Geçmiş sipariş ve harcama takibi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SAĞ PANEL -->
        <div class="col-lg-6 sag-panel">
            <div class="login-kart">
                <div class="logo-circle">
                    <i class="bi bi-capsule fs-3 text-white"></i>
                </div>
                <h4 class="text-center fw-bold mb-1">Hoş Geldiniz</h4>
                <p class="text-center text-muted small mb-4">Devam etmek için giriş yapın</p>

                <?php if ($hata): ?>
                    <div class="alert alert-danger py-2 rounded-3 mb-3">
                        <i class="bi bi-exclamation-circle me-2"></i><?= $hata ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email Adresi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control"
                                   placeholder="ornek@email.com" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Şifre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="sifre" class="form-control"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-giris mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                    </button>
                </form>

                <div class="text-center">
                    <span class="text-muted small">Hesabın yok mu?</span>
                    <a href="/eczane/musteri/kayit.php" class="ms-1 small fw-semibold text-success">Kayıt Ol</a>
                </div>
                <div class="text-center mt-2">
                    <a href="/eczane/musteri/index.php" class="text-muted small">
                        <i class="bi bi-arrow-left me-1"></i>Alışverişe Devam Et
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>