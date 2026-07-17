<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'liste':
        $stmt = $pdo->query("SELECT * FROM tedarikciler ORDER BY ad");
        jsonDon($stmt->fetchAll());
        break;

    case 'ekle':
        $veri = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("
            INSERT INTO tedarikciler (ad, yetkili, telefon, email, adres)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $veri['ad'],
            $veri['yetkili'] ?? null,
            $veri['telefon'] ?? null,
            $veri['email'] ?? null,
            $veri['adres'] ?? null
        ]);
        jsonDon(['basarili' => true, 'id' => $pdo->lastInsertId()]);
        break;

    case 'sil':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM tedarikciler WHERE id = ?");
        $stmt->execute([$id]);
        jsonDon(['basarili' => true]);
        break;

    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}