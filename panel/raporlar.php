<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
girisKontrol();

// Aylık satış verileri
$aylikSatis = $pdo->query("
    SELECT 
        DATE_FORMAT(olusturma_tarihi, '%Y-%m') as ay,
        DATE_FORMAT(olusturma_tarihi, '%b %Y') as ay_label,
        COUNT(*) as siparis_sayisi,
        COALESCE(SUM(toplam_tutar), 0) as ciro
    FROM siparisler
    WHERE durum != 'iptal'
    GROUP BY DATE_FORMAT(olusturma_tarihi, '%Y-%m')
    ORDER BY ay DESC
    LIMIT 6
")->fetchAll();
$aylikSatis = array_reverse($aylikSatis);

// En çok satan ürünler
$enCokSatan = $pdo->query("
    SELECT u.ad, SUM(sd.adet) as toplam_adet, SUM(sd.toplam) as toplam_gelir
    FROM siparis_detay sd
    JOIN urunler u ON sd.urun_id = u.id
    JOIN siparisler s ON sd.siparis_id = s.id
    WHERE s.durum != 'iptal'
    GROUP BY u.id
    ORDER BY toplam_adet DESC
    LIMIT 5
")->fetchAll();

// Kategori bazlı satış
$kategoriSatis = $pdo->query("
    SELECT k.ad, SUM(sd.adet) as toplam_adet, SUM(sd.toplam) as toplam_gelir
    FROM siparis_detay sd
    JOIN urunler u ON sd.urun_id = u.id
    JOIN kategoriler k ON u.kategori_id = k.id
    JOIN siparisler s ON sd.siparis_id = s.id
    WHERE s.durum != 'iptal'
    GROUP BY k.id
    ORDER BY toplam_gelir DESC
")->fetchAll();

// Genel özet
$ozet = $pdo->query("
    SELECT
        COUNT(*) as toplam_siparis,
        COALESCE(SUM(toplam_tutar), 0) as toplam_ciro,
        COALESCE(AVG(toplam_tutar), 0) as ortalama_siparis
    FROM siparisler WHERE durum != 'iptal'
")->fetch();

$toplamMaliyet = $pdo->query("SELECT COALESCE(SUM(toplam_tutar), 0) FROM satin_almalar")->fetchColumn();
$netKar = $ozet['toplam_ciro'] - $toplamMaliyet;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Raporlar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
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

<div class="container mt-4 mb-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-graph-up me-2"></i>Satış Raporları</h4>

    <!-- ÖZET KARTLAR -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-receipt fs-2 text-primary"></i>
                <h3 class="fw-bold mt-2"><?= $ozet['toplam_siparis'] ?></h3>
                <p class="text-muted small mb-0">Toplam Sipariş</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cash fs-2 text-success"></i>
                <h3 class="fw-bold mt-2"><?= number_format($ozet['toplam_ciro'], 2) ?> ₺</h3>
                <p class="text-muted small mb-0">Toplam Ciro</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cash-stack fs-2 text-danger"></i>
                <h3 class="fw-bold mt-2"><?= number_format($toplamMaliyet, 2) ?> ₺</h3>
                <p class="text-muted small mb-0">Toplam Maliyet</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3 <?= $netKar >= 0 ? '' : 'border-danger border' ?>">
                <i class="bi bi-graph-up-arrow fs-2 <?= $netKar >= 0 ? 'text-success' : 'text-danger' ?>"></i>
                <h3 class="fw-bold mt-2 <?= $netKar >= 0 ? 'text-success' : 'text-danger' ?>"><?= number_format($netKar, 2) ?> ₺</h3>
                <p class="text-muted small mb-0">Net Kar</p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- AYLIK CİRO GRAFİĞİ -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold border-0 pt-3">
                    <i class="bi bi-bar-chart me-2 text-success"></i>Aylık Ciro
                </div>
                <div class="card-body">
                    <canvas id="aylikCiroChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- KATEGORİ PASTA GRAFİĞİ -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold border-0 pt-3">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Kategori Dağılımı
                </div>
                <div class="card-body">
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- EN ÇOK SATAN ÜRÜNLER -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold border-0 pt-3">
            <i class="bi bi-trophy me-2 text-warning"></i>En Çok Satan Ürünler
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sıra</th>
                        <th>Ürün Adı</th>
                        <th>Satış Adedi</th>
                        <th>Toplam Gelir</th>
                        <th>Performans</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enCokSatan)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Henüz satış verisi yok</td></tr>
                    <?php else: ?>
                    <?php
                    $maxAdet = $enCokSatan[0]['toplam_adet'];
                    foreach ($enCokSatan as $i => $u):
                        $yuzde = $maxAdet > 0 ? ($u['toplam_adet'] / $maxAdet) * 100 : 0;
                    ?>
                    <tr>
                        <td>
                            <?php if ($i === 0): ?>
                                <span class="badge bg-warning text-dark">#1</span>
                            <?php elseif ($i === 1): ?>
                                <span class="badge bg-secondary">#2</span>
                            <?php elseif ($i === 2): ?>
                                <span class="badge" style="background:#cd7f32">#3</span>
                            <?php else: ?>
                                <span class="text-muted">#<?= $i + 1 ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?= temizle($u['ad']) ?></td>
                        <td><span class="badge bg-primary"><?= $u['toplam_adet'] ?> adet</span></td>
                        <td class="text-success fw-bold"><?= number_format($u['toplam_gelir'], 2) ?> ₺</td>
                        <td style="width: 200px;">
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar bg-success" style="width: <?= $yuzde ?>%"></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Aylık Ciro Grafiği
const aylar = <?= json_encode(array_column($aylikSatis, 'ay_label')) ?>;
const cirolar = <?= json_encode(array_column($aylikSatis, 'ciro')) ?>;
const siparisler = <?= json_encode(array_column($aylikSatis, 'siparis_sayisi')) ?>;

new Chart(document.getElementById('aylikCiroChart'), {
    type: 'bar',
    data: {
        labels: aylar,
        datasets: [
            {
                label: 'Ciro (₺)',
                data: cirolar,
                backgroundColor: 'rgba(26, 135, 84, 0.8)',
                borderRadius: 8,
                yAxisID: 'y'
            },
            {
                label: 'Sipariş Sayısı',
                data: siparisler,
                type: 'line',
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                pointRadius: 5,
                tension: 0.3,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        scales: {
            y: { position: 'left', title: { display: true, text: 'Ciro (₺)' } },
            y1: { position: 'right', title: { display: true, text: 'Sipariş' }, grid: { drawOnChartArea: false } }
        }
    }
});

// Kategori Pasta Grafiği
const kategoriAd = <?= json_encode(array_column($kategoriSatis, 'ad')) ?>;
const kategoriGelir = <?= json_encode(array_column($kategoriSatis, 'toplam_gelir')) ?>;

new Chart(document.getElementById('kategoriChart'), {
    type: 'doughnut',
    data: {
        labels: kategoriAd,
        datasets: [{
            data: kategoriGelir,
            backgroundColor: ['#1a8754', '#0d6efd', '#ffc107', '#dc3545', '#6f42c1', '#20c997'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 } } }
        }
    }
});
</script>
</body>
</html>