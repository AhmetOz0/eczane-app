<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
girisKontrol();

$tedarikciler = $pdo->query("SELECT * FROM tedarikciler ORDER BY ad")->fetchAll();
$urunler = $pdo->query("SELECT * FROM urunler ORDER BY ad")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Satın Alma</title>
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

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-box-arrow-in-down fs-2 text-primary"></i>
                <h3 class="fw-bold mt-2" id="toplamSatinAlma">-</h3>
                <p class="text-muted small mb-0">Toplam Satın Alma</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-cash-stack fs-2 text-danger"></i>
                <h3 class="fw-bold mt-2" id="toplamMaliyet">-</h3>
                <p class="text-muted small mb-0">Toplam Maliyet (₺)</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <i class="bi bi-graph-up-arrow fs-2 text-success"></i>
                <h3 class="fw-bold mt-2" id="beklenenKar">-</h3>
                <p class="text-muted small mb-0">Beklenen Kar (₺)</p>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-box-arrow-in-down me-2"></i>Satın Alma Kayıtları</h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#satinAlModal">
            <i class="bi bi-plus-lg me-1"></i>Yeni Satın Alma
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>İlaç</th>
                        <th>Tedarikçi</th>
                        <th>Adet</th>
                        <th>Alış Fiyatı</th>
                        <th>Satış Fiyatı</th>
                        <th>Birim Kar</th>
                        <th>Toplam Maliyet</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody id="satinAlTablosu">
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="spinner-border text-success"></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YENİ SATIN ALMA MODAL -->
<div class="modal fade" id="satinAlModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-box-arrow-in-down me-2"></i>Yeni Satın Alma</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">İlaç <span class="text-danger">*</span></label>
                    <select id="saUrun" class="form-select">
                        <option value="">Seçiniz</option>
                        <?php foreach ($urunler as $u): ?>
                            <option value="<?= $u['id'] ?>" data-satis="<?= $u['fiyat'] ?>">
                                <?= temizle($u['ad']) ?> (Satış: <?= $u['fiyat'] ?> ₺)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tedarikçi</label>
                    <select id="saTedarikci" class="form-select">
                        <option value="">Seçiniz</option>
                        <?php foreach ($tedarikciler as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= temizle($t['ad']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Adet <span class="text-danger">*</span></label>
                        <input type="number" id="saAdet" class="form-control" placeholder="0" min="1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Alış Fiyatı (₺) <span class="text-danger">*</span></label>
                        <input type="number" id="saAlisFiyati" class="form-control" placeholder="0.00" step="0.01">
                    </div>
                </div>
                <div class="mb-3 p-3 bg-light rounded" id="karHesap" style="display:none">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Satış Fiyatı:</span>
                        <span class="fw-bold" id="hSatisFiyati">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Birim Kar:</span>
                        <span class="fw-bold text-success" id="hBirimKar">-</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Toplam Maliyet:</span>
                        <span class="fw-bold text-danger" id="hToplamMaliyet">-</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Notlar</label>
                    <textarea id="saNotlar" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="satinAlKaydet()">
                    <i class="bi bi-check-lg me-1"></i>Kaydet
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    kayitlariGetir();
    ozetGetir();
});

document.getElementById('saUrun').addEventListener('change', karHesapla);
document.getElementById('saAlisFiyati').addEventListener('input', karHesapla);
document.getElementById('saAdet').addEventListener('input', karHesapla);

function karHesapla() {
    const urunSelect = document.getElementById('saUrun');
    const alisFiyati = parseFloat(document.getElementById('saAlisFiyati').value) || 0;
    const adet = parseInt(document.getElementById('saAdet').value) || 0;
    const secilenOption = urunSelect.options[urunSelect.selectedIndex];
    const satisFiyati = parseFloat(secilenOption.dataset.satis) || 0;

    if (satisFiyati > 0 && alisFiyati > 0) {
        const birimKar = satisFiyati - alisFiyati;
        const toplamMaliyet = alisFiyati * adet;
        document.getElementById('karHesap').style.display = 'block';
        document.getElementById('hSatisFiyati').innerText = satisFiyati.toFixed(2) + ' ₺';
        document.getElementById('hBirimKar').innerText = birimKar.toFixed(2) + ' ₺';
        document.getElementById('hToplamMaliyet').innerText = toplamMaliyet.toFixed(2) + ' ₺';
    }
}

function ozetGetir() {
    fetch('/eczane/api/satin_almalar.php?islem=ozet')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            document.getElementById('toplamSatinAlma').innerText = data.toplam_satin_alma;
            document.getElementById('toplamMaliyet').innerText = parseFloat(data.toplam_maliyet).toFixed(2);
            document.getElementById('beklenenKar').innerText = parseFloat(data.beklenen_kar).toFixed(2);
        });
}

function kayitlariGetir() {
    fetch('/eczane/api/satin_almalar.php?islem=liste')
        .then(function(r) { return r.json(); })
        .then(function(data) { tabloyuDoldur(data); });
}

function tabloyuDoldur(kayitlar) {
    const tbody = document.getElementById('satinAlTablosu');
    if (kayitlar.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Henüz kayıt yok</td></tr>';
        return;
    }
    let html = '';
    for (let i = 0; i < kayitlar.length; i++) {
        const k = kayitlar[i];
        const tarih = new Date(k.satin_alma_tarihi).toLocaleDateString('tr-TR');
        const karRenk = parseFloat(k.birim_kar) > 0 ? 'text-success' : 'text-danger';
        html += '<tr>';
        html += '<td class="fw-semibold">' + k.urun_adi + '</td>';
        html += '<td>' + (k.tedarikci_adi || '-') + '</td>';
        html += '<td><span class="badge bg-primary">' + k.adet + ' adet</span></td>';
        html += '<td>' + parseFloat(k.alis_fiyati).toFixed(2) + ' ₺</td>';
        html += '<td>' + parseFloat(k.satis_fiyati).toFixed(2) + ' ₺</td>';
        html += '<td class="' + karRenk + ' fw-bold">' + parseFloat(k.birim_kar).toFixed(2) + ' ₺</td>';
        html += '<td class="text-danger fw-bold">' + parseFloat(k.toplam_tutar).toFixed(2) + ' ₺</td>';
        html += '<td class="text-muted small">' + tarih + '</td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;
}

function satinAlKaydet() {
    const urunId = document.getElementById('saUrun').value;
    const adet = document.getElementById('saAdet').value;
    const alisFiyati = document.getElementById('saAlisFiyati').value;

    if (!urunId || !adet || !alisFiyati) {
        alert('Zorunlu alanları doldurun!');
        return;
    }

    fetch('/eczane/api/satin_almalar.php?islem=ekle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            urun_id: urunId,
            tedarikci_id: document.getElementById('saTedarikci').value || null,
            adet: adet,
            alis_fiyati: alisFiyati,
            notlar: document.getElementById('saNotlar').value
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            bootstrap.Modal.getInstance(document.getElementById('satinAlModal')).hide();
            document.getElementById('saUrun').value = '';
            document.getElementById('saTedarikci').value = '';
            document.getElementById('saAdet').value = '';
            document.getElementById('saAlisFiyati').value = '';
            document.getElementById('saNotlar').value = '';
            document.getElementById('karHesap').style.display = 'none';
            kayitlariGetir();
            ozetGetir();
        }
    });
}
</script>
</body>
</html>