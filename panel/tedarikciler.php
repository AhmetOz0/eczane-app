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
    <title>EczaneApp — Tedarikçiler</title>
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-truck me-2"></i>Tedarikçi Yönetimi</h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tedarikciModal">
            <i class="bi bi-plus-lg me-1"></i>Yeni Tedarikçi
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Firma Adı</th>
                        <th>Yetkili</th>
                        <th>Telefon</th>
                        <th>Email</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody id="tedarikciTablosu">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <div class="spinner-border text-success"></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YENİ TEDARİKÇİ MODAL -->
<div class="modal fade" id="tedarikciModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-truck me-2"></i>Yeni Tedarikçi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Firma Adı <span class="text-danger">*</span></label>
                    <input type="text" id="tAd" class="form-control" placeholder="Firma adı">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Yetkili Kişi</label>
                    <input type="text" id="tYetkili" class="form-control" placeholder="Yetkili adı">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Telefon</label>
                    <input type="text" id="tTelefon" class="form-control" placeholder="Telefon">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" id="tEmail" class="form-control" placeholder="Email">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Adres</label>
                    <textarea id="tAdres" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="tedarikciKaydet()">
                    <i class="bi bi-check-lg me-1"></i>Kaydet
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    tedarikcileriGetir();
});

function tedarikcileriGetir() {
    fetch('/eczane/api/tedarikciler.php?islem=liste')
        .then(function(r) { return r.json(); })
        .then(function(data) { tabloyuDoldur(data); });
}

function tabloyuDoldur(tedarikciler) {
    const tbody = document.getElementById('tedarikciTablosu');
    if (tedarikciler.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Tedarikçi bulunamadı</td></tr>';
        return;
    }
    let html = '';
    for (let i = 0; i < tedarikciler.length; i++) {
        const t = tedarikciler[i];
        html += '<tr>';
        html += '<td class="fw-semibold">' + t.ad + '</td>';
        html += '<td>' + (t.yetkili || '-') + '</td>';
        html += '<td>' + (t.telefon || '-') + '</td>';
        html += '<td>' + (t.email || '-') + '</td>';
        html += '<td><button class="btn btn-sm btn-outline-danger" onclick="sil(' + t.id + ')"><i class="bi bi-trash"></i></button></td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;
}

function tedarikciKaydet() {
    const ad = document.getElementById('tAd').value.trim();
    if (!ad) { alert('Firma adı zorunlu!'); return; }

    fetch('/eczane/api/tedarikciler.php?islem=ekle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            ad: ad,
            yetkili: document.getElementById('tYetkili').value,
            telefon: document.getElementById('tTelefon').value,
            email: document.getElementById('tEmail').value,
            adres: document.getElementById('tAdres').value
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            bootstrap.Modal.getInstance(document.getElementById('tedarikciModal')).hide();
            document.getElementById('tAd').value = '';
            document.getElementById('tYetkili').value = '';
            document.getElementById('tTelefon').value = '';
            document.getElementById('tEmail').value = '';
            document.getElementById('tAdres').value = '';
            tedarikcileriGetir();
        }
    });
}

function sil(id) {
    if (!confirm('Bu tedarikçiyi silmek istiyor musunuz?')) return;
    fetch('/eczane/api/tedarikciler.php?islem=sil&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.basarili) tedarikcileriGetir();
        });
}
</script>
</body>
</html>