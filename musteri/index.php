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
    <title>EczaneApp — Online Eczane</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --yesil: #1a8754; --yesil-acik: #d1f5e4; }
        body { font-family: 'Segoe UI', sans-serif; }

        .navbar { background: #fff; border-bottom: 2px solid var(--yesil-acik); padding: 12px 24px; }
        .navbar-brand { font-size: 1.5rem; font-weight: 800; color: var(--yesil) !important; }

        .sepet-btn { background: var(--yesil); color: #fff; border: none; border-radius: 50px; padding: 8px 20px; font-weight: 600; }
        .sepet-btn:hover { background: #155d3f; color: #fff; }

        .hero { background: linear-gradient(135deg, #1a8754 0%, #0d6efd 100%); padding: 80px 0; color: white; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: -50%; right: -10%; width: 500px; height: 500px; background: rgba(255,255,255,0.05); border-radius: 50%; }

        .hero-arama { background: white; border-radius: 50px; padding: 8px 8px 8px 24px; display: flex; align-items: center; max-width: 600px; margin: 0 auto; box-shadow: 0 10px 40px rgba(0,0,0,0.15); }
        .hero-arama input { border: none; outline: none; flex: 1; font-size: 1rem; background: transparent; }
        .hero-arama button { background: var(--yesil); color: white; border: none; border-radius: 50px; padding: 10px 24px; font-weight: 600; }

        .ozellik-kart { background: white; border-radius: 16px; padding: 24px; text-align: center; box-shadow: 0 2px 20px rgba(0,0,0,0.06); border: 1px solid #f0f0f0; }
        .ozellik-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; }

        .kategori-btn { border-radius: 50px; padding: 8px 20px; font-weight: 600; border: 2px solid var(--yesil); color: var(--yesil); background: white; transition: all 0.2s; }
        .kategori-btn:hover, .kategori-btn.aktif { background: var(--yesil); color: white; }

        .urun-kart { border: none; border-radius: 16px; box-shadow: 0 2px 15px rgba(0,0,0,0.06); transition: all 0.2s; overflow: hidden; }
        .urun-kart:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.12); }
        .urun-kart .card-body { padding: 20px; }
        .urun-adi { font-weight: 700; font-size: 0.95rem; margin-bottom: 4px; }
        .urun-kategori { color: #888; font-size: 0.8rem; margin-bottom: 12px; }
        .urun-fiyat { font-size: 1.3rem; font-weight: 800; color: var(--yesil); }

        .sepete-ekle-btn { background: var(--yesil); color: white; border: none; border-radius: 50px; padding: 8px 16px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; }
        .sepete-ekle-btn:hover { background: #155d3f; }
        .sepete-ekle-btn.eklendi { background: #6c757d; }

        footer { background: #1a1a2e; color: #aaa; padding: 40px 0 20px; }
        footer h6 { color: white; font-weight: 700; margin-bottom: 16px; }
        footer a { color: #aaa; text-decoration: none; display: block; margin-bottom: 8px; font-size: 0.9rem; }
        footer a:hover { color: var(--yesil); }
    </style>
</head>
<body class="bg-light">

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
            <a href="/eczane/musteri/sepet.php" class="sepet-btn">
                <i class="bi bi-cart3 me-1"></i>Sepet
                <?php if (!empty($_SESSION['sepet'])): ?>
                    <span class="badge bg-danger rounded-pill ms-1"><?= count($_SESSION['sepet']) ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<div class="hero">
    <div class="container text-center">
        <h1 class="fw-bold mb-3" style="font-size:2.5rem">
            <i class="bi bi-heart-pulse me-2"></i>Online Eczaneniz
        </h1>
        <p class="lead mb-5 opacity-75">İhtiyacınız olan ilaçları kolayca bulun, güvenle sipariş verin</p>
        <div class="hero-arama">
            <i class="bi bi-search text-muted me-2"></i>
            <input type="text" id="aramaInput" placeholder="İlaç adı veya barkod ara...">
            <button onclick="aramaYap()">Ara</button>
        </div>
        <div class="d-flex justify-content-center gap-4 mt-4">
            <div class="text-white-50 small"><i class="bi bi-shield-check me-1 text-white"></i>Güvenli Alışveriş</div>
            <div class="text-white-50 small"><i class="bi bi-truck me-1 text-white"></i>Hızlı Teslimat</div>
            <div class="text-white-50 small"><i class="bi bi-award me-1 text-white"></i>Orijinal Ürünler</div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-3">
        <div class="col-md-3">
            <div class="ozellik-kart">
                <div class="ozellik-icon bg-success bg-opacity-10">
                    <i class="bi bi-shield-check text-success"></i>
                </div>
                <h6 class="fw-bold">Güvenli Alışveriş</h6>
                <p class="text-muted small mb-0">Tüm işlemleriniz şifrelenerek korunur</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ozellik-kart">
                <div class="ozellik-icon bg-primary bg-opacity-10">
                    <i class="bi bi-truck text-primary"></i>
                </div>
                <h6 class="fw-bold">Hızlı Teslimat</h6>
                <p class="text-muted small mb-0">Siparişleriniz en kısa sürede kapınıza</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ozellik-kart">
                <div class="ozellik-icon bg-warning bg-opacity-10">
                    <i class="bi bi-award text-warning"></i>
                </div>
                <h6 class="fw-bold">Orijinal Ürünler</h6>
                <p class="text-muted small mb-0">%100 orijinal ve onaylı ürünler</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ozellik-kart">
                <div class="ozellik-icon bg-danger bg-opacity-10">
                    <i class="bi bi-headset text-danger"></i>
                </div>
                <h6 class="fw-bold">7/24 Destek</h6>
                <p class="text-muted small mb-0">Her zaman yanınızdayız</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <h4 class="fw-bold mb-4">Ürünlerimiz</h4>
    <div class="d-flex gap-2 flex-wrap mb-4" id="kategoriFiltre">
        <button class="kategori-btn aktif" onclick="kategoriSec(0, this)">Tümü</button>
        <?php
        $kategoriler = $pdo->query("SELECT * FROM kategoriler ORDER BY ad")->fetchAll();
        foreach ($kategoriler as $k):
        ?>
        <button class="kategori-btn" onclick="kategoriSec(<?= $k['id'] ?>, this)">
            <?= temizle($k['ad']) ?>
        </button>
        <?php endforeach; ?>
    </div>

    <div class="row g-3" id="urunListesi">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-success"></div>
            <p class="mt-2 text-muted">Ürünler yükleniyor...</p>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold mb-3"><i class="bi bi-capsule me-2 text-success"></i>EczaneApp</h5>
                <p class="small">Sağlığınız için güvenilir adresiniz. Orijinal ürünler, hızlı teslimat.</p>
            </div>
            <div class="col-md-2">
                <h6>Kurumsal</h6>
                <a href="#">Hakkımızda</a>
                <a href="#">İletişim</a>
                <a href="#">Blog</a>
            </div>
            <div class="col-md-2">
                <h6>Yardım</h6>
                <a href="#">SSS</a>
                <a href="#">Teslimat</a>
                <a href="#">İade</a>
            </div>
            <div class="col-md-4">
                <h6>İletişim</h6>
                <p class="small"><i class="bi bi-telephone me-2"></i>0850 123 45 67</p>
                <p class="small"><i class="bi bi-envelope me-2"></i>info@eczaneapp.com</p>
                <p class="small"><i class="bi bi-geo-alt me-2"></i>İstanbul, Türkiye</p>
            </div>
        </div>
        <hr style="border-color:#333">
        <div class="text-center small">
            <p class="mb-0">© 2026 EczaneApp — Tüm Hakları Saklıdır.</p>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
let seciliKategori = 0;

document.addEventListener('DOMContentLoaded', function() {
    urumleriGetir();
});

document.getElementById('aramaInput').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length === 0) { urumleriGetir(); return; }
    if (q.length < 2) return;
    fetch('/eczane/api/urunler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            kartlariGoster(data);
            document.getElementById('urunListesi').scrollIntoView({ behavior: 'smooth' });
        });
});

function aramaYap() {
    const q = document.getElementById('aramaInput').value.trim();
    if (q.length < 2) return;
    fetch('/eczane/api/urunler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            kartlariGoster(data);
            document.getElementById('urunListesi').scrollIntoView({ behavior: 'smooth' });
        });
}

function kategoriSec(id, btn) {
    seciliKategori = id;
    document.querySelectorAll('.kategori-btn').forEach(function(b) { b.classList.remove('aktif'); });
    btn.classList.add('aktif');
    urumleriGetir();
}

function urumleriGetir() {
    let url = '/eczane/api/urunler.php?islem=liste';
    if (seciliKategori > 0) url += '&kategori=' + seciliKategori;
    fetch(url)
        .then(function(r) { return r.json(); })
        .then(function(data) { kartlariGoster(data); });
}

function kartlariGoster(urunler) {
    const div = document.getElementById('urunListesi');
    if (urunler.length === 0) {
        div.innerHTML = '<div class="col-12 text-center py-5 text-muted"><i class="bi bi-inbox fs-1"></i><p class="mt-2">Ürün bulunamadı</p></div>';
        return;
    }
    let html = '';
    for (let i = 0; i < urunler.length; i++) {
        const u = urunler[i];
        const stokVar = parseInt(u.stok) > 0;
        const receteli = u.receteli == 1 ? '<span class="badge bg-warning text-dark me-1" style="font-size:0.7rem"><i class="bi bi-file-medical me-1"></i>Reçeteli</span>' : '';
        const stokBadge = stokVar ? '<span class="badge bg-success" style="font-size:0.7rem">Stokta Var</span>' : '<span class="badge bg-danger" style="font-size:0.7rem">Tükendi</span>';

        html += '<div class="col-md-3 col-sm-6">';
        html += '<div class="card urun-kart h-100">';
        html += '<div class="card-body d-flex flex-column">';
        html += '<div class="d-flex gap-1 mb-3">' + stokBadge + receteli + '</div>';
        html += '<p class="urun-adi">' + u.ad + '</p>';
        html += '<p class="urun-kategori"><i class="bi bi-tag me-1"></i>' + (u.kategori_adi || 'Genel') + '</p>';
        html += '<div class="mt-auto d-flex justify-content-between align-items-center">';
        html += '<span class="urun-fiyat">' + parseFloat(u.fiyat).toFixed(2) + ' ₺</span>';
        if (stokVar) {
            html += '<button class="sepete-ekle-btn" onclick="sepeteEkle(' + u.id + ', \'' + u.ad.replace(/\'/g, "\\'") + '\', ' + u.fiyat + ', event)"><i class="bi bi-cart-plus me-1"></i>Ekle</button>';
        } else {
            html += '<button class="sepete-ekle-btn" style="background:#ccc" disabled>Tükendi</button>';
        }
        html += '</div></div></div></div>';
    }
    div.innerHTML = html;
}

function sepeteEkle(id, ad, fiyat, event) {
    fetch('/eczane/api/sepet.php?islem=ekle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id, ad: ad, fiyat: fiyat })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            const btn = event.target.closest('button');
            const orijinal = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check me-1"></i>Eklendi!';
            btn.classList.add('eklendi');
            setTimeout(function() {
                btn.innerHTML = orijinal;
                btn.classList.remove('eklendi');
            }, 1500);

            const sepetBadge = document.querySelector('.sepet-btn .badge');
            if (sepetBadge) {
                sepetBadge.innerText = data.adet;
            } else {
                const sepetBtn = document.querySelector('.sepet-btn');
                sepetBtn.innerHTML = '<i class="bi bi-cart3 me-1"></i>Sepet <span class="badge bg-danger rounded-pill ms-1">' + data.adet + '</span>';
            }
        }
    });
}
</script>
</body>
</html>
</body>
</html>