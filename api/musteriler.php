<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'ara':
        $q = '%' . ($_GET['q'] ?? '') . '%';
        $stmt = $pdo->prepare("
            SELECT * FROM musteriler 
            WHERE ad_soyad LIKE ? OR tc_kimlik LIKE ? OR telefon LIKE ?
            LIMIT 10
        ");
        $stmt->execute([$q, $q, $q]);
        jsonDon($stmt->fetchAll());
        break;

    case 'liste':
        $stmt = $pdo->query("SELECT * FROM musteriler ORDER BY ad_soyad");
        jsonDon($stmt->fetchAll());
        break;

    case 'ekle':
        $veri = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("
            INSERT INTO musteriler (ad_soyad, tc_kimlik, telefon, dogum_tarihi, adres)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $veri['ad_soyad'],
            $veri['tc_kimlik'] ?? null,
            $veri['telefon'] ?? null,
            $veri['dogum_tarihi'] ?? null,
            $veri['adres'] ?? null
        ]);
        jsonDon(['basarili' => true, 'id' => $pdo->lastInsertId()]);
        break;

    case 'sil':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM siparis_detay WHERE siparis_id IN (SELECT id FROM siparisler WHERE musteri_id = ?)");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM siparisler WHERE musteri_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM musteri_hesaplar WHERE musteri_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM musteriler WHERE id = ?");
        $stmt->execute([$id]);
        jsonDon(['basarili' => true]);
        break;

    case 'gecmis':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("
            SELECT 
                s.id,
                s.durum,
                s.toplam_tutar,
                s.adres,
                s.olusturma_tarihi,
                s.guncelleme_tarihi,
                GROUP_CONCAT(u.ad, ' (', sd.adet, ' adet)' SEPARATOR ', ') as urunler
            FROM siparisler s
            JOIN siparis_detay sd ON s.id = sd.siparis_id
            JOIN urunler u ON sd.urun_id = u.id
            WHERE s.musteri_id = ?
            GROUP BY s.id
            ORDER BY s.olusturma_tarihi DESC
        ");
        $stmt->execute([$id]);
        $siparisler = $stmt->fetchAll();

        $ozet = $pdo->prepare("
            SELECT 
                COUNT(*) as toplam_siparis,
                COALESCE(SUM(toplam_tutar), 0) as toplam_harcama,
                COUNT(CASE WHEN durum = 'teslim_edildi' THEN 1 END) as teslim_edilen,
                COUNT(CASE WHEN durum = 'iptal' THEN 1 END) as iptal_edilen,
                COUNT(CASE WHEN durum = 'beklemede' THEN 1 END) as bekleyen
            FROM siparisler
            WHERE musteri_id = ?
        ");
        $ozet->execute([$id]);

        jsonDon([
            'ozet' => $ozet->fetch(),
            'siparisler' => $siparisler
        ]);
        break;

    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}