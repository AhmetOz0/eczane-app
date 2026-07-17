<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

if (!isset($_SESSION['musteri_id'])) {
    header('Location: /eczane/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Siparişlerim</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --yesil: #1a8754; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
        .navbar { background: #fff; border-bottom: 2px solid #d1f5e4; padding: 12px 24px; }
        .navbar-brand { font-size: 1.5rem; font-weight: 800; color: var(--yesil) !important; }
        .siparis-kart { border: none; border-radius: 16px; box-shadow: 0 2px 15px rgba(0,0,0,0.06); margin-bottom: 16px; overflow: hidden; transition: all 0.2s; }
        .siparis-kart:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .siparis-header { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
        .siparis-body { padding: 16px 20px; }
        .durum-badge { padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; }
        .durum-beklemede { background: #fff3cd; color: #856404; }
        .durum-onaylandi { background: #d1ecf1; color: #0c5460; }
        .durum-hazirlaniyor { background: #cce5ff; color: #004085; }
        .durum-teslim_edildi { background: #d4edda; color: #155724; }
        .durum-iptal { background: #f8d7da; color: #721c24; }
        .zaman-cubugu { display: flex; align-items: center; gap: 0; margin-top: 12px; }
        .zaman-adim { display: flex; flex-direction: column; align-items: center; flex: 1; }
        .zaman-nokta { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; z-index: 1; }
        .zaman-cizgi { height: 3px; flex: 1; margin-top: -14px; }
        .zaman-label { font-size: 0.7rem; margin-top: 6px; text-align: center; color: #888; }
        .aktif-adim .zaman-nokta { background: var(--yesil); color: white; }
        .aktif-adim .zaman-label { color: var(--yesil); font-weight: 700; }
        .tamamlanan-adim .zaman-nokta { background: var(--yesil); color: white; }
        .bekleyen-adim .zaman-nokta { background: #e9ecef; color: #aaa; }
        .tamamlanan-cizgi { background: var(--yesil); }
        .bekleyen-cizgi { background: #e9ecef; }
        .bos-siparis { text-align: center; padding: 80px 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/eczane/musteri/index.php">
            <i class="bi bi-capsule me-2"></i>EczaneApp
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-md-block">
                <i class="bi bi-person-circle me-1"></i><?= temizle($_SESSION['musteri_ad']) ?>
            </span>
            <a href="/eczane/musteri/sepet.php" class="btn btn-outline-success btn-sm rounded-pill">
                <i class="bi bi-cart3 me-1"></i>Sepet
            </a>
            <a href="/eczane/musteri/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-arrow-left me-1"></i>Alışverişe Dön
            </a>
            <a href="/eczane/musteri/cikis.php" class="btn btn-outline-danger btn-sm rounded-pill">Çıkış</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">

    <?php if (isset($_GET['basarili'])): ?>
        <div class="alert alert-success rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Siparişiniz alındı!</strong> Eczanemiz en kısa sürede hazırlayacaktır.
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Siparişlerim</h4>
    </div>

    <div id="siparisListesi">
        <div class="text-center py-5">
            <div class="spinner-border text-success"></div>
            <p class="mt-2 text-muted">Yükleniyor...</p>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    siparisleriGetir();
});

function siparisleriGetir() {
    fetch('/eczane/api/siparisler.php?islem=musteri_liste')
        .then(function(r) { return r.json(); })
        .then(function(data) { siparisleriGoster(data); });
}

function siparisleriGoster(siparisler) {
    const div = document.getElementById('siparisListesi');

    if (siparisler.length === 0) {
        div.innerHTML = '<div class="bos-siparis"><i class="bi bi-inbox" style="font-size:4rem;color:#dee2e6"></i><p class="mt-3 fw-semibold text-muted">Henüz siparişiniz yok</p><a href="/eczane/musteri/index.php" class="btn btn-success rounded-pill mt-2"><i class="bi bi-cart-plus me-1"></i>Alışverişe Başla</a></div>';
        return;
    }

    const adimlar = ['beklemede', 'onaylandi', 'hazirlaniyor', 'teslim_edildi'];
    const adimIkon = {
        'beklemede': 'bi-clock',
        'onaylandi': 'bi-check',
        'hazirlaniyor': 'bi-box-seam',
        'teslim_edildi': 'bi-house-check'
    };
    const adimYazi = {
        'beklemede': 'Beklemede',
        'onaylandi': 'Onaylandı',
        'hazirlaniyor': 'Hazırlanıyor',
        'teslim_edildi': 'Teslim Edildi'
    };

    const durumYazi = {
        'beklemede': 'Beklemede',
        'onaylandi': 'Onaylandı',
        'hazirlaniyor': 'Hazırlanıyor',
        'teslim_edildi': 'Teslim Edildi',
        'iptal': 'İptal Edildi'
    };

    let html = '';
    for (let i = 0; i < siparisler.length; i++) {
        const s = siparisler[i];
        const tarih = new Date(s.olusturma_tarihi).toLocaleDateString('tr-TR');
        const saat = new Date(s.olusturma_tarihi).toLocaleTimeString('tr-TR', {hour: '2-digit', minute: '2-digit'});
        const durumIndex = adimlar.indexOf(s.durum);

        html += '<div class="card siparis-kart">';

        // HEADER
        html += '<div class="siparis-header">';
        html += '<div>';
        html += '<span class="fw-bold me-3">#' + s.id + ' No\'lu Sipariş</span>';
        html += '<span class="text-muted small"><i class="bi bi-calendar me-1"></i>' + tarih + ' ' + saat + '</span>';
        html += '</div>';
        if (s.durum === 'iptal') {
            html += '<span class="durum-badge durum-iptal"><i class="bi bi-x-circle me-1"></i>İptal Edildi</span>';
        } else {
            html += '<span class="durum-badge durum-' + s.durum + '">' + (durumYazi[s.durum] || s.durum) + '</span>';
        }
        html += '</div>';

        // BODY
        html += '<div class="siparis-body">';
        html += '<div class="row">';
        html += '<div class="col-md-8">';
        html += '<p class="mb-1 small"><i class="bi bi-box me-2 text-muted"></i><strong>Ürünler:</strong> ' + (s.urunler || '-') + '</p>';
        html += '<p class="mb-1 small"><i class="bi bi-geo-alt me-2 text-muted"></i><strong>Adres:</strong> ' + (s.adres || '-') + '</p>';
        html += '<p class="mb-0 fw-bold text-success"><i class="bi bi-cash me-2"></i>' + parseFloat(s.toplam_tutar).toFixed(2) + ' ₺</p>';
        html += '</div>';
        html += '</div>';

        // ZAMAN ÇİZGİSİ
        if (s.durum !== 'iptal') {
            html += '<div class="zaman-cubugu mt-3">';
            for (let j = 0; j < adimlar.length; j++) {
                const adim = adimlar[j];
                let adimClass = 'bekleyen-adim';
                if (j < durumIndex) adimClass = 'tamamlanan-adim';
                else if (j === durumIndex) adimClass = 'aktif-adim';

                if (j > 0) {
                    const cizgiClass = j <= durumIndex ? 'tamamlanan-cizgi' : 'bekleyen-cizgi';
                    html += '<div class="zaman-cizgi ' + cizgiClass + '"></div>';
                }

                html += '<div class="zaman-adim ' + adimClass + '">';
                html += '<div class="zaman-nokta"><i class="bi ' + adimIkon[adim] + '"></i></div>';
                html += '<div class="zaman-label">' + adimYazi[adim] + '</div>';
                html += '</div>';
            }
            html += '</div>';
        }

        html += '</div></div>';
    }

    div.innerHTML = html;
}
</script>
</body>
</html>