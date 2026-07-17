<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

if (isset($_SESSION['musteri_id'])) {
    header('Location: /eczane/musteri/index.php');
    exit;
}

$hata = '';
$basari = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = temizle($_POST['ad_soyad']);
    $email = temizle($_POST['email']);
    $telefon = temizle($_POST['telefon']);
    $sifre = $_POST['sifre'];
    $sifre2 = $_POST['sifre2'];

    if (!$ad_soyad || !$email || !$sifre) {
        $hata = 'Zorunlu alanları doldurun!';
    } elseif ($sifre !== $sifre2) {
        $hata = 'Şifreler eşleşmiyor!';
    } elseif (strlen($sifre) < 6) {
        $hata = 'Şifre en az 6 karakter olmalı!';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM musteri_hesaplar WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $hata = 'Bu email zaten kayıtlı!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO musteriler (ad_soyad, telefon) VALUES (?, ?)");
            $stmt->execute([$ad_soyad, $telefon]);
            $musteriId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO musteri_hesaplar (musteri_id, email, sifre) VALUES (?, ?, ?)");
            $stmt->execute([$musteriId, $email, password_hash($sifre, PASSWORD_DEFAULT)]);

            $basari = 'Kayıt başarılı! Giriş yapabilirsiniz.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Kayıt Ol</title>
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
        .adim { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 28px; }
        .adim-no { width: 36px; height: 36px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; }
        .sag-panel { display: flex; align-items: center; justify-content: center; padding: 40px; }
        .kayit-kart { background: white; border-radius: 24px; padding: 48px 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); width: 100%; max-width: 460px; }
        .logo-circle { width: 64px; height: 64px; background: linear-gradient(135deg, #1a8754, #0d6efd); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1.5px solid #e8e8e8; font-size: 0.95rem; }
        .form-control:focus { border-color: #1a8754; box-shadow: 0 0 0 3px rgba(26,135,84,0.1); }
        .input-group-text { border-radius: 12px 0 0 12px; border: 1.5px solid #e8e8e8; border-right: none; background: #f8f9fa; }
        .input-group .form-control { border-radius: 0 12px 12px 0; }
        .btn-kayit { background: linear-gradient(135deg, #1a8754, #0d6efd); border: none; border-radius: 12px; padding: 13px; font-weight: 700; font-size: 1rem; color: white; width: 100%; transition: opacity 0.2s; }
        .btn-kayit:hover { opacity: 0.9; color: white; }
        .sifre-guc { height: 4px; border-radius: 2px; margin-top: 6px; transition: all 0.3s; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        <!-- SOL PANEL -->
        <div class="col-lg-5 sol-panel d-none d-lg-flex">
            <div style="max-width: 360px;">
                <div class="mb-4">
                    <i class="bi bi-capsule" style="font-size: 3rem;"></i>
                </div>
                <h2 class="mb-2">EczaneApp'e Katıl</h2>
                <p class="mb-5" style="opacity:0.85">Ücretsiz hesap oluştur, kolayca sipariş ver.</p>

                <div class="adim">
                    <div class="adim-no">1</div>
                    <div>
                        <div class="fw-bold">Hesap Oluştur</div>
                        <div style="opacity:0.75; font-size:0.9rem">Ad, email ve şifrenizi girin</div>
                    </div>
                </div>
                <div class="adim">
                    <div class="adim-no">2</div>
                    <div>
                        <div class="fw-bold">İlaç Seçin</div>
                        <div style="opacity:0.75; font-size:0.9rem">Kategori veya arama ile bulun</div>
                    </div>
                </div>
                <div class="adim">
                    <div class="adim-no">3</div>
                    <div>
                        <div class="fw-bold">Sipariş Verin</div>
                        <div style="opacity:0.75; font-size:0.9rem">Adresinizi girin, onaylayın</div>
                    </div>
                </div>
                <div class="adim">
                    <div class="adim-no">4</div>
                    <div>
                        <div class="fw-bold">Takip Edin</div>
                        <div style="opacity:0.75; font-size:0.9rem">Siparişinizi anlık takip edin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SAĞ PANEL -->
        <div class="col-lg-7 sag-panel">
            <div class="kayit-kart">
                <div class="logo-circle">
                    <i class="bi bi-capsule fs-3 text-white"></i>
                </div>
                <h4 class="text-center fw-bold mb-1">Hesap Oluştur</h4>
                <p class="text-center text-muted small mb-4">Ücretsiz kayıt olun, hemen alışverişe başlayın</p>

                <?php if ($hata): ?>
                    <div class="alert alert-danger py-2 rounded-3">
                        <i class="bi bi-exclamation-circle me-2"></i><?= $hata ?>
                    </div>
                <?php endif; ?>

                <?php if ($basari): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle me-2"></i><?= $basari ?>
                        <div class="mt-2">
                            <a href="/eczane/login.php" class="btn btn-success btn-sm rounded-pill">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Giriş Yap
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!$basari): ?>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Ad Soyad <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="ad_soyad" class="form-control" placeholder="Adınız Soyadınız" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="E-posta adresiniz" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Telefon</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone text-muted"></i></span>
                                <input type="text" name="telefon" class="form-control" placeholder="Telefon numaranız">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Şifre <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="sifre" id="sifre" class="form-control" placeholder="En az 6 karakter" required oninput="sifreguc(this.value)">
                            </div>
                            <div class="sifre-guc bg-secondary" id="sifreguc"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Şifre Tekrar <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" name="sifre2" class="form-control" placeholder="Tekrar girin" required>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn-kayit">
                                <i class="bi bi-person-plus me-2"></i>Kayıt Ol
                            </button>
                        </div>
                    </div>
                </form>
                <?php endif; ?>

                <div class="text-center mt-3">
                    <span class="text-muted small">Zaten hesabın var mı?</span>
                    <a href="/eczane/login.php" class="ms-1 small fw-semibold text-success">Giriş Yap</a>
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
<script>
function sifreguc(sifre) {
    const bar = document.getElementById('sifreguc');
    if (sifre.length === 0) {
        bar.style.width = '0%';
        bar.className = 'sifre-guc bg-secondary';
    } else if (sifre.length < 6) {
        bar.style.width = '33%';
        bar.className = 'sifre-guc bg-danger';
    } else if (sifre.length < 10) {
        bar.style.width = '66%';
        bar.className = 'sifre-guc bg-warning';
    } else {
        bar.style.width = '100%';
        bar.className = 'sifre-guc bg-success';
    }
}
</script>
</body>
</html>