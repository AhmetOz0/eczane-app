<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
girisKontrol();

$bugunSiparis = $pdo->query("SELECT COUNT(*) FROM siparisler WHERE DATE(olusturma_tarihi) = CURDATE()")->fetchColumn();
$bekleyenSiparis = $pdo->query("SELECT COUNT(*) FROM siparisler WHERE durum = 'beklemede'")->fetchColumn();
$bugunCiro = $pdo->query("SELECT COALESCE(SUM(toplam_tutar), 0) FROM siparisler WHERE DATE(olusturma_tarihi) = CURDATE() AND durum != 'iptal'")->fetchColumn();
$genelCiro = $pdo->query("SELECT COALESCE(SUM(toplam_tutar), 0) FROM siparisler WHERE durum != 'iptal'")->fetchColumn();
$kritikStok = $pdo->query("SELECT COUNT(*) FROM urunler WHERE stok <= kritik_stok")->fetchColumn();
$toplamUrun = $pdo->query("SELECT COUNT(*) FROM urunler")->fetchColumn();
$toplamMusteri = $pdo->query("SELECT COUNT(*) FROM musteriler")->fetchColumn();
$toplamSiparis = $pdo->query("SELECT COUNT(*) FROM siparisler WHERE durum != 'iptal'")->fetchColumn();
$toplamMaliyet = $pdo->query("SELECT COALESCE(SUM(toplam_tutar), 0) FROM satin_almalar")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <span class="navbar-brand fw-bold">
        <i class="bi bi-capsule me-2"></i>EczaneApp Panel
    </span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white small">
            <i class="bi bi-person-circle me-1"></i>
            <?= temizle($_SESSION['ad_soyad']) ?>
            <span class="badge bg-light text-success ms-1"><?= temizle($_SESSION['rol']) ?></span>
        </span>
        <a href="/eczane/logout.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i>Çıkış
        </a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Hoş geldin, <?= temizle($_SESSION['ad_soyad']) ?>!</h4>
        <button class="btn btn-outline-danger btn-sm" onclick="satislariSifirla()">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Satışları Sıfırla
        </button>
    </div>

    <!-- İSTATİSTİK KARTLARI -->
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-bag-check fs-2 text-warning"></i>
                <h3 class="fw-bold mt-2"><?= $bugunSiparis ?></h3>
                <p class="text-muted small mb-0">Bugünkü Sipariş</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3 <?= $bekleyenSiparis > 0 ? 'border-warning border' : '' ?>">
                <i class="bi bi-clock fs-2 text-danger"></i>
                <h3 class="fw-bold mt-2"><?= $bekleyenSiparis ?></h3>
                <p class="text-muted small mb-0">Bekleyen Sipariş</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cash fs-2 text-success"></i>
                <h3 class="fw-bold mt-2"><?= number_format($bugunCiro, 2) ?></h3>
                <p class="text-muted small mb-0">Bugünkü Ciro (₺)</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-graph-up fs-2 text-primary"></i>
                <h3 class="fw-bold mt-2"><?= number_format($genelCiro, 2) ?></h3>
                <p class="text-muted small mb-0">Genel Ciro (₺)</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cash-stack fs-2 text-danger"></i>
                <h3 class="fw-bold mt-2"><?= number_format($toplamMaliyet, 2) ?></h3>
                <p class="text-muted small mb-0">Toplam Maliyet (₺)</p>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-people fs-2 text-secondary"></i>
                <h3 class="fw-bold mt-2"><?= $toplamMusteri ?></h3>
                <p class="text-muted small mb-0">Toplam Müşteri</p>
            </div>
        </div>
    </div>

    <!-- MENÜ KARTLARI -->
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-box-seam fs-1 text-primary"></i>
                <h5 class="mt-2 fw-bold">Ürünler</h5>
                <p class="text-muted small">Stok yönetimi</p>
                <a href="/eczane/panel/urunler.php" class="btn btn-primary btn-sm">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-bag-check fs-1 text-warning"></i>
                <h5 class="mt-2 fw-bold">Siparişler</h5>
                <p class="text-muted small">Sipariş yönetimi</p>
                <?php if ($bekleyenSiparis > 0): ?>
                    <span class="badge bg-danger mb-1"><?= $bekleyenSiparis ?> bekleyen</span>
                <?php endif; ?>
                <a href="/eczane/panel/siparisler.php" class="btn btn-warning btn-sm">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cart-check fs-1 text-success"></i>
                <h5 class="mt-2 fw-bold">Satış</h5>
                <p class="text-muted small">Yüz yüze satış</p>
                <a href="/eczane/panel/satis.php" class="btn btn-success btn-sm">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-people fs-1 text-info"></i>
                <h5 class="mt-2 fw-bold">Müşteriler</h5>
                <p class="text-muted small">Müşteri yönetimi</p>
                <a href="/eczane/panel/musteriler.php" class="btn btn-info btn-sm text-white">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-box-arrow-in-down fs-1 text-primary"></i>
                <h5 class="mt-2 fw-bold">Satın Alma</h5>
                <p class="text-muted small">Tedarik yönetimi</p>
                <a href="/eczane/panel/satin_almalar.php" class="btn btn-primary btn-sm">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-truck fs-1 text-secondary"></i>
                <h5 class="mt-2 fw-bold">Tedarikçiler</h5>
                <p class="text-muted small">Toptancı yönetimi</p>
                <a href="/eczane/panel/tedarikciler.php" class="btn btn-secondary btn-sm">Git</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-graph-up fs-1 text-danger"></i>
                <h5 class="mt-2 fw-bold">Raporlar</h5>
                <p class="text-muted small">Satış istatistikleri</p>
                <a href="/eczane/panel/raporlar.php" class="btn btn-danger btn-sm">Git</a>
            </div>
        </div>
    </div>

    <?php if ($kritikStok > 0): ?>
    <div class="mt-4">
        <h5 class="fw-bold text-danger mb-3">
            <i class="bi bi-exclamation-triangle me-2"></i>Kritik Stok Uyarıları
        </h5>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-danger">
                        <tr>
                            <th>İlaç Adı</th>
                            <th>Mevcut Stok</th>
                            <th>Kritik Seviye</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $kritikUrunler = $pdo->query("SELECT * FROM urunler WHERE stok <= kritik_stok ORDER BY stok ASC")->fetchAll();
                        foreach ($kritikUrunler as $u):
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= temizle($u['ad']) ?></td>
                            <td>
                                <span class="badge <?= $u['stok'] == 0 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                    <?= $u['stok'] ?> adet
                                </span>
                            </td>
                            <td><?= $u['kritik_stok'] ?> adet</td>
                            <td>
                                <?= $u['stok'] == 0
                                    ? '<span class="text-danger fw-bold">Tükendi!</span>'
                                    : '<span class="text-warning fw-bold">Kritik Seviye</span>' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
function satislariSifirla() {
    if (!confirm('Tüm satış ve sipariş kayıtları silinecek! Stoklar etkilenmeyecek. Emin misiniz?')) return;
    if (!confirm('Bu işlem GERİ ALINAMAZ! Devam etmek istiyor musunuz?')) return;

    fetch('/eczane/api/siparisler.php?islem=sifirla')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.basarili) {
                alert('Tüm satış kayıtları silindi!');
                location.reload();
            }
        });
}
</script>
</body>
</html>