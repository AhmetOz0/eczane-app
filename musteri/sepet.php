<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

if (!isset($_SESSION['sepet'])) {
    $_SESSION['sepet'] = [];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Sepetim</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --yesil: #1a8754; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
        .navbar { background: #fff; border-bottom: 2px solid #d1f5e4; padding: 12px 24px; }
        .navbar-brand { font-size: 1.5rem; font-weight: 800; color: var(--yesil) !important; }
        .sepet-kart { border: none; border-radius: 16px; box-shadow: 0 2px 20px rgba(0,0,0,0.06); }
        .ozet-kart { border: none; border-radius: 16px; box-shadow: 0 2px 20px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .adet-btn { width: 32px; height: 32px; border-radius: 50%; border: 1.5px solid #dee2e6; background: white; font-weight: 700; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
        .adet-btn:hover { background: var(--yesil); color: white; border-color: var(--yesil); }
        .siparis-btn { background: linear-gradient(135deg, #1a8754, #0d6efd); border: none; border-radius: 12px; padding: 14px; font-weight: 700; font-size: 1rem; color: white; transition: opacity 0.2s; }
        .siparis-btn:hover { opacity: 0.9; color: white; }
        .bos-sepet { padding: 60px 20px; text-align: center; }
        .bos-sepet i { font-size: 4rem; color: #dee2e6; }
        .geri-link { color: var(--yesil); font-size: 0.85rem; text-decoration: none; }
        .geri-link:hover { text-decoration: underline; color: var(--yesil); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/eczane/musteri/index.php">
            <i class="bi bi-capsule me-2"></i>EczaneApp
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <?php if (isset($_SESSION['musteri_id'])): ?>
                <span class="text-muted small d-none d-md-block">
                    <i class="bi bi-person-circle me-1"></i><?= temizle($_SESSION['musteri_ad']) ?>
                </span>
                <a href="/eczane/musteri/siparisler.php" class="btn btn-outline-success btn-sm rounded-pill">
                    <i class="bi bi-clock-history me-1"></i>Siparişlerim
                </a>
                <a href="/eczane/musteri/cikis.php" class="btn btn-outline-danger btn-sm rounded-pill">Çıkış</a>
            <?php else: ?>
                <a href="/eczane/login.php" class="btn btn-outline-success btn-sm rounded-pill">Giriş Yap</a>
                <a href="/eczane/musteri/kayit.php" class="btn btn-success btn-sm rounded-pill">Kayıt Ol</a>
            <?php endif; ?>
            <a href="/eczane/musteri/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-arrow-left me-1"></i>Alışverişe Dön
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-cart3 me-2 text-success"></i>Sepetim</h4>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card sepet-kart">
                <div class="card-body p-0" id="sepetIcerik">
                    <div class="text-center py-5">
                        <div class="spinner-border text-success"></div>
                        <p class="mt-2 text-muted">Yükleniyor...</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card ozet-kart">
                <div class="card-header bg-success text-white fw-bold" style="border-radius: 16px 16px 0 0;">
                    <i class="bi bi-receipt me-2"></i>Sipariş Özeti
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ara Toplam</span>
                        <span id="araToplam" class="fw-semibold">0.00 ₺</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Kargo</span>
                        <span class="text-success fw-semibold">Ücretsiz</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Toplam</span>
                        <span class="text-success" id="genelToplam">0.00 ₺</span>
                    </div>

                    <?php if (!isset($_SESSION['musteri_id'])): ?>
                        <div class="alert alert-warning small rounded-3">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Sipariş vermek için giriş yapmalısınız.
                        </div>
                        <a href="/eczane/login.php" class="btn siparis-btn w-100">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                        </a>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">
                                <i class="bi bi-geo-alt me-1 text-success"></i>Teslimat Adresi
                            </label>
                            <textarea id="adres" class="form-control rounded-3" rows="3"
                                      placeholder="Adresinizi girin..." style="border: 1.5px solid #e0e0e0; resize: none;"></textarea>
                        </div>
                        <button class="btn siparis-btn w-100" onclick="siparisVer()">
                            <i class="bi bi-check-circle me-2"></i>Sipariş Ver
                        </button>
                    <?php endif; ?>

                    <div class="mt-3 d-flex gap-2 justify-content-center">
                        <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i>Güvenli Ödeme</small>
                        <small class="text-muted"><i class="bi bi-truck text-success me-1"></i>Ücretsiz Kargo</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
let sepetVerisi = [];

document.addEventListener('DOMContentLoaded', function() {
    sepetYukle();
});

function sepetYukle() {
    fetch('/eczane/api/sepet.php?islem=liste')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            sepetVerisi = data;
            sepetGoster(data);
        });
}

function sepetGoster(sepet) {
    const div = document.getElementById('sepetIcerik');

    if (sepet.length === 0) {
        div.innerHTML = '<div class="bos-sepet"><i class="bi bi-cart-x"></i><p class="mt-3 fw-semibold text-muted">Sepetiniz boş</p><a href="/eczane/musteri/index.php" class="geri-link"><i class="bi bi-arrow-left me-1"></i>Alışverişe Dön</a></div>';
        document.getElementById('araToplam').innerText = '0.00 ₺';
        document.getElementById('genelToplam').innerText = '0.00 ₺';
        return;
    }

    let html = '<div class="p-3">';
    let toplam = 0;

    for (let i = 0; i < sepet.length; i++) {
        const item = sepet[i];
        const ara = item.fiyat * item.adet;
        toplam += ara;

        html += '<div class="d-flex align-items-center gap-3 py-3 ' + (i < sepet.length - 1 ? 'border-bottom' : '') + '">';
        html += '<div class="bg-success bg-opacity-10 rounded-3 p-3"><i class="bi bi-capsule text-success fs-4"></i></div>';
        html += '<div class="flex-grow-1">';
        html += '<div class="fw-bold">' + item.ad + '</div>';
        html += '<div class="text-muted small">' + parseFloat(item.fiyat).toFixed(2) + ' ₺ / adet</div>';
        html += '</div>';
        html += '<div class="d-flex align-items-center gap-2">';
        html += '<button class="adet-btn" onclick="adetDegistir(' + item.id + ', ' + (item.adet - 1) + ')">-</button>';
        html += '<span class="fw-bold px-2">' + item.adet + '</span>';
        html += '<button class="adet-btn" onclick="adetDegistir(' + item.id + ', ' + (item.adet + 1) + ')">+</button>';
        html += '</div>';
        html += '<div class="fw-bold text-success ms-2" style="min-width:80px;text-align:right">' + parseFloat(ara).toFixed(2) + ' ₺</div>';
        html += '<button class="btn btn-sm btn-outline-danger rounded-circle" style="width:34px;height:34px;padding:0" onclick="urunSil(' + item.id + ')"><i class="bi bi-trash"></i></button>';
        html += '</div>';
    }

    html += '</div>';
    div.innerHTML = html;

    document.getElementById('araToplam').innerText = parseFloat(toplam).toFixed(2) + ' ₺';
    document.getElementById('genelToplam').innerText = parseFloat(toplam).toFixed(2) + ' ₺';
}

function adetDegistir(id, yeniAdet) {
    fetch('/eczane/api/sepet.php?islem=guncelle&id=' + id + '&adet=' + yeniAdet)
        .then(function(r) { return r.json(); })
        .then(function() { sepetYukle(); });
}

function urunSil(id) {
    fetch('/eczane/api/sepet.php?islem=sil&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function() { sepetYukle(); });
}

function siparisVer() {
    const adres = document.getElementById('adres').value.trim();
    if (!adres) { alert('Lütfen teslimat adresinizi girin!'); return; }
    if (sepetVerisi.length === 0) { alert('Sepetiniz boş!'); return; }
    if (!confirm('Siparişi onaylamak istiyor musunuz?')) return;

    fetch('/eczane/api/siparisler.php?islem=olustur', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ sepet: sepetVerisi, adres: adres })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            fetch('/eczane/api/sepet.php?islem=temizle');
            window.location.href = '/eczane/musteri/siparisler.php?basarili=1';
        } else {
            alert('Hata: ' + data.hata);
        }
    });
}
</script>
</body>
</html>