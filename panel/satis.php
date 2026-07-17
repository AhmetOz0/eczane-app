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
    <title>EczaneApp — Satış</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a href="/eczane/dashboard.php" class="navbar-brand fw-bold">
        <i class="bi bi-capsule me-2"></i>EczaneApp
    </a>
    <div class="d-flex align-items-center gap-3">
        <a href="/eczane/dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
        <span class="text-white small"><?= temizle($_SESSION['ad_soyad']) ?></span>
        <a href="/eczane/logout.php" class="btn btn-outline-light btn-sm">Çıkış</a>
    </div>
</nav>

<div class="container mt-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-cart-check me-2"></i>Satış Ekranı</h4>

    <!-- MÜŞTERİ SEÇİMİ -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">
            <i class="bi bi-person me-2"></i>Müşteri Seç
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" id="musteriArama" class="form-control"
                           placeholder="İsim veya TC kimlik ile ara...">
                    <div id="musteriSonuclari" class="mt-1"></div>
                </div>
                <div class="col-md-4">
                    <div id="seciliMusteri" class="alert alert-success py-2 mb-0 d-none">
                        <i class="bi bi-person-check me-1"></i>
                        <span id="seciliMusteriAd"></span>
                        <button class="btn btn-sm btn-outline-danger ms-2 py-0" onclick="musteriTemizle()">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div id="musteriYok" class="alert alert-warning py-2 mb-0">
                        <i class="bi bi-person-x me-1"></i>Müşteri seçilmedi
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- SOL: Ürün Arama -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-search me-2"></i>Ürün Ara
                </div>
                <div class="card-body">
                    <input type="text" id="satisArama" class="form-control form-control-lg mb-3"
                           placeholder="İlaç adı veya barkod yaz...">
                    <div id="aramaSonuclari"></div>
                </div>
            </div>
        </div>

        <!-- SAĞ: Sepet -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white fw-semibold">
                    <i class="bi bi-cart me-2"></i>Sepet
                </div>
                <div class="card-body p-0">
                    <div id="sepetListesi" class="p-3">
                        <p class="text-muted text-center py-3">
                            <i class="bi bi-cart-x fs-1"></i><br>Sepet boş
                        </p>
                    </div>
                    <div class="border-top p-3">
                        <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                            <span>Toplam:</span>
                            <span class="text-success" id="toplamTutar">0.00 ₺</span>
                        </div>
                        <button class="btn btn-success w-100" onclick="satisiTamamla()">
                            <i class="bi bi-check-circle me-2"></i>Satışı Tamamla
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ADET SEÇİM MODAL -->
<div class="modal fade" id="adetModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title" id="adetModalBaslik">Adet Seç</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-1">Mevcut stok: <strong id="mevcutStok"></strong> adet</p>
                <input type="number" id="adetInput" class="form-control form-control-lg text-center"
                       value="1" min="1">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="adetOnayla()">
                    <i class="bi bi-plus me-1"></i>Sepete Ekle
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
let sepet = [];
let seciliUrun = null;
let seciliMusteriId = null;

// MÜŞTERİ ARAMA
document.getElementById('musteriArama').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length < 2) {
        document.getElementById('musteriSonuclari').innerHTML = '';
        return;
    }

    fetch('/eczane/api/musteriler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(musteriler) {
            let html = '<div class="list-group">';
            if (musteriler.length === 0) {
                html += '<div class="list-group-item text-muted small">Müşteri bulunamadı</div>';
            }
            for (let i = 0; i < musteriler.length; i++) {
                const m = musteriler[i];
                html += '<button class="list-group-item list-group-item-action py-2" onclick="musteriSec(' + m.id + ', \'' + m.ad_soyad.replace(/'/g, "\\'") + '\')">';
                html += '<div class="fw-semibold">' + m.ad_soyad + '</div>';
                html += '<small class="text-muted">' + (m.tc_kimlik || '') + ' ' + (m.telefon || '') + '</small>';
                html += '</button>';
            }
            html += '</div>';
            document.getElementById('musteriSonuclari').innerHTML = html;
        });
});

function musteriSec(id, ad) {
    seciliMusteriId = id;
    document.getElementById('seciliMusteriAd').innerText = ad;
    document.getElementById('seciliMusteri').classList.remove('d-none');
    document.getElementById('musteriYok').classList.add('d-none');
    document.getElementById('musteriArama').value = '';
    document.getElementById('musteriSonuclari').innerHTML = '';
}

function musteriTemizle() {
    seciliMusteriId = null;
    document.getElementById('seciliMusteri').classList.add('d-none');
    document.getElementById('musteriYok').classList.remove('d-none');
}

// ÜRÜN ARAMA
document.getElementById('satisArama').addEventListener('input', function() {
    const q = this.value.trim();
    if (q.length < 2) {
        document.getElementById('aramaSonuclari').innerHTML = '';
        return;
    }

    fetch('/eczane/api/urunler.php?islem=ara&q=' + encodeURIComponent(q))
        .then(function(r) { return r.json(); })
        .then(function(urunler) {
            let html = '<div class="list-group">';
            if (urunler.length === 0) {
                html += '<div class="list-group-item text-muted">Ürün bulunamadı</div>';
            }
            for (let i = 0; i < urunler.length; i++) {
                const u = urunler[i];
                const stokRenk = parseInt(u.stok) <= 0 ? 'text-danger' : 'text-success';
                const disabled = parseInt(u.stok) <= 0 ? 'disabled' : '';
                html += '<button class="list-group-item list-group-item-action ' + disabled + '" ';
                html += 'onclick="adetSec(' + u.id + ', \'' + u.ad.replace(/'/g, "\\'") + '\', ' + u.fiyat + ', ' + u.stok + ')">';
                html += '<div class="d-flex justify-content-between">';
                html += '<span class="fw-semibold">' + u.ad + '</span>';
                html += '<span class="' + stokRenk + ' small fw-bold">Stok: ' + u.stok + '</span>';
                html += '</div>';
                html += '<small class="text-muted">' + parseFloat(u.fiyat).toFixed(2) + ' ₺';
                if (u.receteli == 1) html += ' &nbsp;<span class="badge bg-warning text-dark">Reçeteli</span>';
                html += '</small>';
                html += '</button>';
            }
            html += '</div>';
            document.getElementById('aramaSonuclari').innerHTML = html;
        });
});

function adetSec(id, ad, fiyat, stok) {
    if (stok <= 0) return;
    const mevcutIndex = sepet.findIndex(function(s) { return s.id === id; });
    const sepettekiAdet = mevcutIndex >= 0 ? sepet[mevcutIndex].adet : 0;
    const kalanStok = stok - sepettekiAdet;

    if (kalanStok <= 0) {
        alert('Bu üründen daha fazla ekleyemezsiniz, stok yetersiz!');
        return;
    }

    seciliUrun = { id: id, ad: ad, fiyat: fiyat, stok: stok, kalanStok: kalanStok };
    document.getElementById('adetModalBaslik').innerText = ad;
    document.getElementById('mevcutStok').innerText = kalanStok;
    document.getElementById('adetInput').value = 1;
    document.getElementById('adetInput').max = kalanStok;
    new bootstrap.Modal(document.getElementById('adetModal')).show();
}

function adetOnayla() {
    const adet = parseInt(document.getElementById('adetInput').value);
    if (!adet || adet < 1) { alert('Geçerli bir adet girin!'); return; }
    if (adet > seciliUrun.kalanStok) {
        alert('Stok yetersiz! Maksimum ' + seciliUrun.kalanStok + ' adet ekleyebilirsiniz.');
        return;
    }

    const mevcutIndex = sepet.findIndex(function(s) { return s.id === seciliUrun.id; });
    if (mevcutIndex >= 0) {
        sepet[mevcutIndex].adet += adet;
    } else {
        sepet.push({ id: seciliUrun.id, ad: seciliUrun.ad, fiyat: seciliUrun.fiyat, adet: adet, stok: seciliUrun.stok });
    }

    bootstrap.Modal.getInstance(document.getElementById('adetModal')).hide();
    sepetGuncelle();
    document.getElementById('satisArama').value = '';
    document.getElementById('aramaSonuclari').innerHTML = '';
}

function sepetGuncelle() {
    const div = document.getElementById('sepetListesi');
    if (sepet.length === 0) {
        div.innerHTML = '<p class="text-muted text-center py-3"><i class="bi bi-cart-x fs-1"></i><br>Sepet boş</p>';
        document.getElementById('toplamTutar').innerText = '0.00 ₺';
        return;
    }

    let html = '';
    let toplam = 0;
    for (let i = 0; i < sepet.length; i++) {
        const item = sepet[i];
        const ara = item.fiyat * item.adet;
        toplam += ara;
        html += '<div class="d-flex justify-content-between align-items-center border-bottom py-2 px-3">';
        html += '<div>';
        html += '<div class="fw-semibold small">' + item.ad + '</div>';
        html += '<div class="d-flex align-items-center gap-2 mt-1">';
        html += '<button class="btn btn-outline-secondary btn-sm px-2 py-0" onclick="adetDegistir(' + i + ', -1)">-</button>';
        html += '<span class="fw-bold">' + item.adet + '</span>';
        html += '<button class="btn btn-outline-secondary btn-sm px-2 py-0" onclick="adetDegistir(' + i + ', 1)">+</button>';
        html += '<span class="text-muted small">x ' + parseFloat(item.fiyat).toFixed(2) + ' ₺</span>';
        html += '</div>';
        html += '</div>';
        html += '<div class="d-flex flex-column align-items-end gap-1">';
        html += '<span class="fw-bold text-success">' + parseFloat(ara).toFixed(2) + ' ₺</span>';
        html += '<button class="btn btn-sm btn-outline-danger px-2 py-0" onclick="sepettenCikar(' + i + ')">';
        html += '<i class="bi bi-trash"></i></button>';
        html += '</div>';
        html += '</div>';
    }
    div.innerHTML = html;
    document.getElementById('toplamTutar').innerText = parseFloat(toplam).toFixed(2) + ' ₺';
}

function adetDegistir(index, miktar) {
    const yeniAdet = sepet[index].adet + miktar;
    if (yeniAdet < 1) { sepettenCikar(index); return; }
    if (yeniAdet > sepet[index].stok) { alert('Stok yetersiz!'); return; }
    sepet[index].adet = yeniAdet;
    sepetGuncelle();
}

function sepettenCikar(index) {
    sepet.splice(index, 1);
    sepetGuncelle();
}

function satisiTamamla() {
    if (sepet.length === 0) { alert('Sepet boş!'); return; }
    if (!seciliMusteriId) {
        if (!confirm('Müşteri seçilmedi. Anonim satış olarak tamamlansın mı?')) return;
    }
    if (!confirm('Satışı tamamlamak istiyor musunuz?')) return;

    fetch('/eczane/api/satislar.php?islem=tamamla', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ sepet: sepet, musteri_id: seciliMusteriId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.basarili) {
            alert('Satış tamamlandı!\nToplam: ' + parseFloat(data.toplam).toFixed(2) + ' ₺');
            sepet = [];
            seciliMusteriId = null;
            sepetGuncelle();
            musteriTemizle();
        } else {
            alert('Hata: ' + data.hata);
        }
    });
}
</script>
</body>
</html>