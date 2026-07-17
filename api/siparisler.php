<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'olustur':
        if (!isset($_SESSION['musteri_id'])) {
            jsonDon(['hata' => 'Giriş yapmalısınız!'], 401);
        }

        $veri = json_decode(file_get_contents('php://input'), true);
        $sepet = $veri['sepet'] ?? [];
        $adres = $veri['adres'] ?? '';

        if (empty($sepet)) {
            jsonDon(['hata' => 'Sepet boş!'], 400);
        }

        $toplam = 0;
        foreach ($sepet as $item) {
            $toplam += $item['fiyat'] * $item['adet'];
        }

        $stmt = $pdo->prepare("INSERT INTO siparisler (musteri_id, toplam_tutar, adres) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['musteri_id'], $toplam, $adres]);
        $siparisId = $pdo->lastInsertId();

        foreach ($sepet as $item) {
            $stmt = $pdo->prepare("INSERT INTO siparis_detay (siparis_id, urun_id, adet, birim_fiyat, toplam) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$siparisId, $item['id'], $item['adet'], $item['fiyat'], $item['fiyat'] * $item['adet']]);
        }

        jsonDon(['basarili' => true, 'siparis_id' => $siparisId]);
        break;

    case 'musteri_liste':
        if (!isset($_SESSION['musteri_id'])) {
            jsonDon(['hata' => 'Giriş yapmalısınız!'], 401);
        }

        $stmt = $pdo->prepare("
            SELECT s.*,
                GROUP_CONCAT(u.ad, ' (', sd.adet, ' adet)' SEPARATOR ', ') as urunler
            FROM siparisler s
            JOIN siparis_detay sd ON s.id = sd.siparis_id
            JOIN urunler u ON sd.urun_id = u.id
            WHERE s.musteri_id = ?
            GROUP BY s.id
            ORDER BY s.olusturma_tarihi DESC
        ");
        $stmt->execute([$_SESSION['musteri_id']]);
        jsonDon($stmt->fetchAll());
        break;

    case 'panel_liste':
        if (!isset($_SESSION['kullanici_id'])) {
            jsonDon(['hata' => 'Yetkisiz!'], 401);
        }

        $stmt = $pdo->query("
            SELECT s.*, m.ad_soyad as musteri_adi, m.telefon,
                GROUP_CONCAT(u.ad, ' (', sd.adet, ' adet)' SEPARATOR ', ') as urunler
            FROM siparisler s
            JOIN musteriler m ON s.musteri_id = m.id
            JOIN siparis_detay sd ON s.id = sd.siparis_id
            JOIN urunler u ON sd.urun_id = u.id
            GROUP BY s.id
            ORDER BY s.olusturma_tarihi DESC
        ");
        jsonDon($stmt->fetchAll());
        break;

    case 'durum_guncelle':
        if (!isset($_SESSION['kullanici_id'])) {
            jsonDon(['hata' => 'Yetkisiz!'], 401);
        }

        $id = $_GET['id'] ?? 0;
        $durum = $_GET['durum'] ?? '';
        $gecerliDurumlar = ['beklemede', 'onaylandi', 'hazirlaniyor', 'teslim_edildi', 'iptal'];

        if (!in_array($durum, $gecerliDurumlar)) {
            jsonDon(['hata' => 'Geçersiz durum!'], 400);
        }

        $stmt = $pdo->prepare("UPDATE siparisler SET durum = ? WHERE id = ?");
        $stmt->execute([$durum, $id]);
        jsonDon(['basarili' => true]);
        break;
    case 'sifirla':
        if (!isset($_SESSION['kullanici_id'])) {
            jsonDon(['hata' => 'Yetkisiz!'], 401);
        }
        $pdo->query("DELETE FROM siparis_detay");
        $pdo->query("DELETE FROM siparisler");
        $pdo->query("DELETE FROM satis_detay");
        $pdo->query("DELETE FROM satislar");
        jsonDon(['basarili' => true]);
        break;
    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}