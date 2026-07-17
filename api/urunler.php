<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'liste':
        $kategori = $_GET['kategori'] ?? 0;
        if ($kategori > 0) {
            $stmt = $pdo->prepare("
                SELECT u.*, k.ad as kategori_adi 
                FROM urunler u 
                LEFT JOIN kategoriler k ON u.kategori_id = k.id 
                WHERE u.kategori_id = ?
                ORDER BY u.ad
            ");
            $stmt->execute([$kategori]);
        } else {
            $stmt = $pdo->query("
                SELECT u.*, k.ad as kategori_adi 
                FROM urunler u 
                LEFT JOIN kategoriler k ON u.kategori_id = k.id 
                ORDER BY u.ad
            ");
        }
        jsonDon($stmt->fetchAll());
        break;

    case 'ara':
        $q = '%' . ($_GET['q'] ?? '') . '%';
        $stmt = $pdo->prepare("
            SELECT u.*, k.ad as kategori_adi 
            FROM urunler u 
            LEFT JOIN kategoriler k ON u.kategori_id = k.id 
            WHERE u.ad LIKE ? OR u.barkod LIKE ?
            LIMIT 10
        ");
        $stmt->execute([$q, $q]);
        jsonDon($stmt->fetchAll());
        break;

    case 'detay':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
        $stmt->execute([$id]);
        $urun = $stmt->fetch();
        if ($urun) {
            jsonDon($urun);
        } else {
            jsonDon(['hata' => 'Ürün bulunamadı'], 404);
        }
        break;

    case 'ekle':
        $veri = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("
            INSERT INTO urunler (barkod, ad, kategori_id, fiyat, stok, kritik_stok, receteli, aciklama)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $veri['barkod'] ?? null,
            $veri['ad'],
            $veri['kategori_id'] ?? null,
            $veri['fiyat'],
            $veri['stok'],
            $veri['kritik_stok'] ?? 10,
            $veri['receteli'] ?? 0,
            $veri['aciklama'] ?? null
        ]);
        jsonDon(['basarili' => true, 'id' => $pdo->lastInsertId()]);
        break;

    case 'sil':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM urunler WHERE id = ?");
        $stmt->execute([$id]);
        jsonDon(['basarili' => true]);
        break;

    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}