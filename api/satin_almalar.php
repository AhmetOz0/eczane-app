<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'liste':
        $stmt = $pdo->query("
            SELECT sa.*, u.ad as urun_adi, u.fiyat as satis_fiyati,
                t.ad as tedarikci_adi,
                (u.fiyat - sa.alis_fiyati) as birim_kar,
                (u.fiyat - sa.alis_fiyati) * sa.adet as toplam_kar
            FROM satin_almalar sa
            JOIN urunler u ON sa.urun_id = u.id
            LEFT JOIN tedarikciler t ON sa.tedarikci_id = t.id
            ORDER BY sa.satin_alma_tarihi DESC
        ");
        jsonDon($stmt->fetchAll());
        break;

    case 'ekle':
        $veri = json_decode(file_get_contents('php://input'), true);
        $adet = (int)$veri['adet'];
        $alisFiyati = (float)$veri['alis_fiyati'];
        $toplam = $adet * $alisFiyati;

        // Satın alma kaydı oluştur
        $stmt = $pdo->prepare("
            INSERT INTO satin_almalar (urun_id, tedarikci_id, adet, alis_fiyati, toplam_tutar, notlar)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $veri['urun_id'],
            $veri['tedarikci_id'] ?? null,
            $adet,
            $alisFiyati,
            $toplam,
            $veri['notlar'] ?? null
        ]);

        // Stoku artır ve alış fiyatını güncelle
        $stmt = $pdo->prepare("
            UPDATE urunler SET stok = stok + ?, alis_fiyati = ? WHERE id = ?
        ");
        $stmt->execute([$adet, $alisFiyati, $veri['urun_id']]);

        jsonDon(['basarili' => true]);
        break;

    case 'ozet':
        $stmt = $pdo->query("
            SELECT 
                COUNT(*) as toplam_satin_alma,
                COALESCE(SUM(toplam_tutar), 0) as toplam_maliyet,
                COALESCE(SUM((u.fiyat - sa.alis_fiyati) * sa.adet), 0) as beklenen_kar
            FROM satin_almalar sa
            JOIN urunler u ON sa.urun_id = u.id
        ");
        jsonDon($stmt->fetch());
        break;

    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}