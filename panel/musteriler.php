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
    <title>EczaneApp — Müşteriler</title>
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
        <h4 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Müşteri Yönetimi</h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#musteriModal">
            <i class="bi bi-plus-lg me-1"></i>Yeni Müşteri
        </button>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="aramaInput" class="form-control border-start-0"
                       placeholder="İsim, TC kimlik veya telefon ile ara...">
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>TC Kimlik</th>
                        <th>Telefon</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody id="musteriTablosu">
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <div class="spinner-border text-success" role="status"></div>
                            <p class="mt-2 text-muted">Yükleniyor...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YENİ MÜŞTERİ MODAL -->
<div class="modal fade" id="musteriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Yeni Müşteri</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ad Soyad <span class="text-danger">*</span></label>
                    <input type="text" id="mAd" class="form-control" placeholder="Adınız Soyadınız">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">TC Kimlik No</label>
                    <input type="text" id="mTc" class="form-control" placeholder="TC Kimlik Numaranız" maxlength="11">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Telefon</label>
                    <input type="text" id="mTelefon" class="form-control" placeholder="Telefon Numaranız">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Doğum Tarihi</label>
                    <input type="date" id="mDogum" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Adres</label>
                    <textarea id="mAdres" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="musteriKaydet()">
                    <i class="bi bi-check-lg me-1"></i>Kaydet
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MÜŞTERİ PROFİL MODAL -->
<div class="modal fade" id="gecmisModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="gecmisBaslik">Müşteri Profili</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="gecmisIcerik">
                <div class="text-center py-3">
                    <div class="spinner-border text-info"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    musterileriGetir();
});

document.getElementById('aramaInput').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length === 0) { musterileriGetir(); return; }
    if (q.length < 2) return;
    fetch('/eczane/api/musteriler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(data) { tabloyuDoldur(data); });
});

function musterileriGetir() {
    fetch('/eczane/api/musteriler.php?islem=liste')
        .then(function(r) { return r.json(); })
        .then(function(data) { tabloyuDoldur(data); });
}

function tabloyuDoldur(musteriler) {
    const tbody = document.getElementById('musteriTablosu');
    if (musteriler.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Müşteri bulunamadı</td></tr>';
        return;
    }
    let html = '';
    for (let i = 0; i < musteriler.length; i++) {
        const m = musteriler[i];
        html += '<tr>';
        html += '<td class="fw-semibold">' + m.ad_soyad + '</td>';
        html += '<td><code>' + (m.tc_kimlik || '-') + '</code></td>';
        html += '<td>' + (m.telefon || '-') + '</td>';
        html += '<td>';
        html += '<button class="btn btn-sm btn-outline-info me-1" onclick="gecmisGoster(' + m.id + ', \'' + m.ad_soyad.replace(/\'/g, "\\'") + '\')">';
        html += '<i class="bi bi-person-lines-fill me-1"></i>Profil</button>';
        html += '<button class="btn btn-sm btn-outline-danger" onclick="musteriSil(' + m.id + ', \'' + m.ad_soyad.replace(/\'/g, "\\'") + '\')">';
        html += '<i class="bi bi-trash"></i></button>';
        html += '</td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;
}

function musteriKaydet() {
    const ad = document.getElementById('mAd').value.trim();
    if (!ad) { alert('Ad soyad zorunlu!'); return; }
    fetch('/eczane/api/musteriler.php?islem=ekle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            ad_soyad: ad,
            tc_kimlik: document.getElementById('mTc').value,
            telefon: document.getElementById('mTelefon').value,
            dogum_tarihi: document.getElementById('mDogum').value || null,
            adres: document.getElementById('mAdres').value
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            bootstrap.Modal.getInstance(document.getElementById('musteriModal')).hide();
            document.getElementById('mAd').value = '';
            document.getElementById('mTc').value = '';
            document.getElementById('mTelefon').value = '';
            document.getElementById('mDogum').value = '';
            document.getElementById('mAdres').value = '';
            musterileriGetir();
        }
    });
}

function musteriSil(id, ad) {
    if (!confirm(ad + ' adlı müşteriyi silmek istediğinize emin misiniz?\nTüm sipariş geçmişi de silinecek!')) return;
    fetch('/eczane/api/musteriler.php?islem=sil&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.basarili) musterileriGetir();
        });
}

function gecmisGoster(id, ad) {
    document.getElementById('gecmisBaslik').innerText = ad + ' — Müşteri Profili';
    document.getElementById('gecmisIcerik').innerHTML = '<div class="text-center py-3"><div class="spinner-border text-info"></div></div>';
    new bootstrap.Modal(document.getElementById('gecmisModal')).show();

    fetch('/eczane/api/musteriler.php?islem=gecmis&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            const ozet = data.ozet;
            const siparisler = data.siparisler;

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
            html += '<div class="row g-2 mb-3">';
            html += '<div class="col-3"><div class="card text-center p-2 border-0 bg-light"><div class="fw-bold fs-5">' + ozet.toplam_siparis + '</div><div class="small text-muted">Toplam Sipariş</div></div></div>';
            html += '<div class="col-3"><div class="card text-center p-2 border-0 bg-success bg-opacity-10"><div class="fw-bold fs-5 text-success">' + parseFloat(ozet.toplam_harcama).toFixed(2) + ' ₺</div><div class="small text-muted">Toplam Harcama</div></div></div>';
            html += '<div class="col-3"><div class="card text-center p-2 border-0 bg-primary bg-opacity-10"><div class="fw-bold fs-5 text-primary">' + ozet.teslim_edilen + '</div><div class="small text-muted">Teslim Edilen</div></div></div>';
            html += '<div class="col-3"><div class="card text-center p-2 border-0 bg-danger bg-opacity-10"><div class="fw-bold fs-5 text-danger">' + ozet.iptal_edilen + '</div><div class="small text-muted">İptal Edilen</div></div></div>';
            html += '</div>';

            if (siparisler.length === 0) {
                html += '<p class="text-muted text-center py-3">Henüz sipariş yok</p>';
            } else {
                html += '<div class="table-responsive"><table class="table table-sm table-hover">';
                html += '<thead class="table-light"><tr><th>#</th><th>Ürünler</th><th>Adres</th><th>Sipariş Tarihi</th><th>Teslim/Güncelleme</th><th>Tutar</th><th>Durum</th></tr></thead><tbody>';

                for (let i = 0; i < siparisler.length; i++) {
                    const s = siparisler[i];
                    const renk = durumRenk[s.durum] || 'secondary';
                    const yazi = durumYazi[s.durum] || s.durum;
                    const olusturma = new Date(s.olusturma_tarihi).toLocaleDateString('tr-TR') + ' ' + new Date(s.olusturma_tarihi).toLocaleTimeString('tr-TR', {hour: '2-digit', minute: '2-digit'});
                    const guncelleme = new Date(s.guncelleme_tarihi).toLocaleDateString('tr-TR') + ' ' + new Date(s.guncelleme_tarihi).toLocaleTimeString('tr-TR', {hour: '2-digit', minute: '2-digit'});

                    html += '<tr>';
                    html += '<td>#' + s.id + '</td>';
                    html += '<td class="small">' + (s.urunler || '-') + '</td>';
                    html += '<td class="small">' + (s.adres || '-') + '</td>';
                    html += '<td class="small">' + olusturma + '</td>';
                    html += '<td class="small">' + guncelleme + '</td>';
                    html += '<td class="fw-bold text-success small">' + parseFloat(s.toplam_tutar).toFixed(2) + ' ₺</td>';
                    html += '<td><span class="badge bg-' + renk + '">' + yazi + '</span></td>';
                    html += '</tr>';
                }
                html += '</tbody></table></div>';
            }

            document.getElementById('gecmisIcerik').innerHTML = html;
        });
}
</script>
</body>
</html>