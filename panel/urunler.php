<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
girisKontrol();

// Kategorileri PHP ile çekiyoruz (dropdown için)
$kategoriler = $pdo->query("SELECT * FROM kategoriler ORDER BY ad")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EczaneApp — Ürünler</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a href="/eczane/dashboard.php" class="navbar-brand fw-bold">
        <i class="bi bi-capsule me-2"></i>EczaneApp
    </a>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white small"><?= temizle($_SESSION['ad_soyad']) ?></span>
        <a href="/eczane/logout.php" class="btn btn-outline-light btn-sm">Çıkış</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Ürün Yönetimi</h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#urunModal">
            <i class="bi bi-plus-lg me-1"></i>Yeni Ürün
        </button>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="aramaInput" class="form-control border-start-0"
                       placeholder="İlaç adı veya barkod ile ara...">
                <span class="input-group-text bg-white" id="aramaSpinner" style="display:none">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                </span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>İlaç Adı</th>
                        <th>Barkod</th>
                        <th>Kategori</th>
                        <th>Fiyat</th>
                        <th>Stok</th>
                        <th>Reçeteli</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody id="urunTablosu">
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="spinner-border text-success" role="status"></div>
                            <p class="mt-2 text-muted">Yükleniyor...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YENİ ÜRÜN MODAL -->
<div class="modal fade" id="urunModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Yeni Ürün Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="modalHata" class="alert alert-danger d-none"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">İlaç Adı <span class="text-danger">*</span></label>
                    <input type="text" id="urunAd" class="form-control" placeholder="Parol 500mg">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Barkod</label>
                    <input type="text" id="urunBarkod" class="form-control" placeholder="8699504010001">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select id="urunKategori" class="form-select">
                            <option value="">Seçiniz</option>
                            <?php foreach ($kategoriler as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= temizle($k['ad']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Fiyat (₺) <span class="text-danger">*</span></label>
                        <input type="number" id="urunFiyat" class="form-control" placeholder="0.00" step="0.01">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok Adedi <span class="text-danger">*</span></label>
                        <input type="number" id="urunStok" class="form-control" placeholder="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kritik Stok</label>
                        <input type="number" id="urunKritikStok" class="form-control" value="10">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="urunReceteli">
                        <label class="form-check-label" for="urunReceteli">Reçeteli ilaç</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="urunKaydet()">
                    <i class="bi bi-check-lg me-1"></i>Kaydet
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    urumleriGetir();
});

document.getElementById('aramaInput').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length === 0) { urumleriGetir(); return; }
    if (q.length < 2) return;

    document.getElementById('aramaSpinner').style.display = 'flex';
    fetch('/eczane/api/urunler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            tabloyuDoldur(data);
            document.getElementById('aramaSpinner').style.display = 'none';
        });
});

function urumleriGetir() {
    fetch('/eczane/api/urunler.php?islem=liste')
        .then(function(r) { return r.json(); })
        .then(function(data) { tabloyuDoldur(data); });
}

function tabloyuDoldur(urunler) {
    const tbody = document.getElementById('urunTablosu');
    if (urunler.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Ürün bulunamadı</td></tr>';
        return;
    }
    let html = '';
    for (let i = 0; i < urunler.length; i++) {
        const u = urunler[i];
        const stokRenk = parseInt(u.stok) <= parseInt(u.kritik_stok) ? 'bg-danger' : 'bg-success';
        const receteliHtml = u.receteli == 1
            ? '<span class="badge bg-warning text-dark">Reçeteli</span>'
            : '<span class="badge bg-light text-dark">Serbest</span>';
        html += '<tr>';
        html += '<td class="fw-semibold">' + u.ad + '</td>';
        html += '<td><code>' + (u.barkod || '-') + '</code></td>';
        html += '<td><span class="badge bg-secondary">' + (u.kategori_adi || '-') + '</span></td>';
        html += '<td class="text-success fw-bold">' + parseFloat(u.fiyat).toFixed(2) + ' ₺</td>';
        html += '<td><span class="badge ' + stokRenk + '">' + u.stok + ' adet</span></td>';
        html += '<td>' + receteliHtml + '</td>';
        html += '<td>';
        html += '<button class="btn btn-sm btn-outline-danger" onclick="sil(' + u.id + ')"><i class="bi bi-trash"></i></button>';
        html += '</td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;
}

function urunKaydet() {
    const ad = document.getElementById('urunAd').value.trim();
    const fiyat = document.getElementById('urunFiyat').value;
    const stok = document.getElementById('urunStok').value;

    if (!ad || !fiyat || !stok) {
        document.getElementById('modalHata').classList.remove('d-none');
        document.getElementById('modalHata').innerText = 'Lütfen zorunlu alanları doldurun!';
        return;
    }

    // AJAX ile POST isteği — JSON gönderiyoruz
    fetch('/eczane/api/urunler.php?islem=ekle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            ad: ad,
            barkod: document.getElementById('urunBarkod').value,
            kategori_id: document.getElementById('urunKategori').value || null,
            fiyat: fiyat,
            stok: stok,
            kritik_stok: document.getElementById('urunKritikStok').value || 10,
            receteli: document.getElementById('urunReceteli').checked ? 1 : 0
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            bootstrap.Modal.getInstance(document.getElementById('urunModal')).hide();
            document.getElementById('urunAd').value = '';
            document.getElementById('urunBarkod').value = '';
            document.getElementById('urunFiyat').value = '';
            document.getElementById('urunStok').value = '';
            document.getElementById('modalHata').classList.add('d-none');
            urumleriGetir(); // tabloyu yenile
        }
    });
}

function sil(id) {
    if (!confirm('Bu ürünü silmek istediğinize emin misiniz?')) return;
    fetch('/eczane/api/urunler.php?islem=sil&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.basarili) urumleriGetir();
        });
}
</script>
</body>
</html>