<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
girisKontrol();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Siparişler</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a href="/eczane/panel/dashboard.php" class="navbar-brand fw-bold">
        <i class="bi bi-capsule me-2"></i>EczaneApp Panel
    </a>
    <div class="d-flex align-items-center gap-3">
        <a href="/eczane/panel/dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
        <span class="text-white small"><?= temizle($_SESSION['ad_soyad']) ?></span>
        <a href="/eczane/logout.php" class="btn btn-outline-light btn-sm">Çıkış</a>
    </div>
</nav>

<div class="container mt-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-bag-check me-2"></i>Sipariş Yönetimi</h4>

    <!-- FİLTRE -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-warning btn-sm" onclick="filtrele('beklemede')">
                    <i class="bi bi-clock me-1"></i>Beklemede
                </button>
                <button class="btn btn-info btn-sm text-white" onclick="filtrele('onaylandi')">
                    <i class="bi bi-check me-1"></i>Onaylandı
                </button>
                <button class="btn btn-primary btn-sm" onclick="filtrele('hazirlaniyor')">
                    <i class="bi bi-box me-1"></i>Hazırlanıyor
                </button>
                <button class="btn btn-success btn-sm" onclick="filtrele('teslim_edildi')">
                    <i class="bi bi-check-circle me-1"></i>Teslim Edildi
                </button>
                <button class="btn btn-danger btn-sm" onclick="filtrele('iptal')">
                    <i class="bi bi-x-circle me-1"></i>İptal
                </button>
                <button class="btn btn-secondary btn-sm" onclick="filtrele('')">
                    Tümü
                </button>
            </div>
        </div>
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
let tumSiparisler = [];

document.addEventListener('DOMContentLoaded', function() {
    siparisleriGetir();
});

function siparisleriGetir() {
    fetch('/eczane/api/siparisler.php?islem=panel_liste')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            tumSiparisler = data;
            siparisleriGoster(data);
        });
}

function filtrele(durum) {
    if (!durum) {
        siparisleriGoster(tumSiparisler);
        return;
    }
    const filtrelenmis = tumSiparisler.filter(function(s) { return s.durum === durum; });
    siparisleriGoster(filtrelenmis);
}

function siparisleriGoster(siparisler) {
    const div = document.getElementById('siparisListesi');

    if (siparisler.length === 0) {
        div.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1"></i><p class="mt-2">Sipariş bulunamadı</p></div>';
        return;
    }

    const durumRenk = {
        'beklemede': 'warning',
        'onaylandi': 'info',
        'hazirlaniyor': 'primary',
        'teslim_edildi': 'success',
        'iptal': 'danger'
    };

    const durumYazi = {
        'beklemede': 'Beklemede',
        'onaylandi': 'Onaylandı',
        'hazirlaniyor': 'Hazırlanıyor',
        'teslim_edildi': 'Teslim Edildi',
        'iptal': 'İptal'
    };

    let html = '';
    for (let i = 0; i < siparisler.length; i++) {
        const s = siparisler[i];
        const renk = durumRenk[s.durum] || 'secondary';
        const yazi = durumYazi[s.durum] || s.durum;
        const tarih = new Date(s.olusturma_tarihi).toLocaleDateString('tr-TR');
        const saat = new Date(s.olusturma_tarihi).toLocaleTimeString('tr-TR', {hour: '2-digit', minute: '2-digit'});

        html += '<div class="card border-0 shadow-sm mb-3">';
        html += '<div class="card-header bg-white d-flex justify-content-between align-items-center">';
        html += '<div>';
        html += '<span class="fw-bold">Sipariş #' + s.id + '</span>';
        html += '<span class="text-muted small ms-3"><i class="bi bi-person me-1"></i>' + s.musteri_adi + '</span>';
        html += '<span class="text-muted small ms-3"><i class="bi bi-telephone me-1"></i>' + (s.telefon || '-') + '</span>';
        html += '<span class="text-muted small ms-3"><i class="bi bi-calendar me-1"></i>' + tarih + ' ' + saat + '</span>';
        html += '</div>';
        html += '<span class="badge bg-' + renk + ' fs-6">' + yazi + '</span>';
        html += '</div>';
        html += '<div class="card-body">';
        html += '<div class="row">';
        html += '<div class="col-md-8">';
        html += '<p class="mb-1"><i class="bi bi-box me-2 text-muted"></i><strong>Ürünler:</strong> ' + (s.urunler || '-') + '</p>';
        html += '<p class="mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i><strong>Adres:</strong> ' + (s.adres || '-') + '</p>';
        html += '<p class="mb-0"><i class="bi bi-cash me-2 text-muted"></i><strong class="text-success">' + parseFloat(s.toplam_tutar).toFixed(2) + ' ₺</strong></p>';
        html += '</div>';
        html += '<div class="col-md-4">';
        html += '<p class="fw-semibold small mb-2">Durum Güncelle:</p>';
        html += '<div class="d-flex flex-wrap gap-1">';

        if (s.durum === 'beklemede') {
            html += '<button class="btn btn-sm btn-info text-white" onclick="durumGuncelle(' + s.id + ', \'onaylandi\')">Onayla</button>';
            html += '<button class="btn btn-sm btn-danger" onclick="durumGuncelle(' + s.id + ', \'iptal\')">İptal Et</button>';
        } else if (s.durum === 'onaylandi') {
            html += '<button class="btn btn-sm btn-primary" onclick="durumGuncelle(' + s.id + ', \'hazirlaniyor\')">Hazırlanıyor</button>';
        } else if (s.durum === 'hazirlaniyor') {
            html += '<button class="btn btn-sm btn-success" onclick="durumGuncelle(' + s.id + ', \'teslim_edildi\')">Teslim Edildi</button>';
        } else if (s.durum === 'teslim_edildi') {
            html += '<span class="text-success small"><i class="bi bi-check-circle me-1"></i>Tamamlandı</span>';
        } else if (s.durum === 'iptal') {
            html += '<span class="text-danger small"><i class="bi bi-x-circle me-1"></i>İptal edildi</span>';
        }

        html += '</div>';
        html += '</div>';
        html += '</div>';
        html += '</div>';
        html += '</div>';
    }
    div.innerHTML = html;
}

function durumGuncelle(id, durum) {
    fetch('/eczane/api/siparisler.php?islem=durum_guncelle&id=' + id + '&durum=' + durum)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.basarili) {
                siparisleriGetir();
            }
        });
}
</script>
</body>
</html>