<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['sepet'])) {
    $_SESSION['sepet'] = [];
}

$islem = $_GET['islem'] ?? '';

switch ($islem) {

    case 'ekle':
        $veri = json_decode(file_get_contents('php://input'), true);
        $id = $veri['id'];
        $ad = $veri['ad'];
        $fiyat = $veri['fiyat'];

        if (isset($_SESSION['sepet'][$id])) {
            $_SESSION['sepet'][$id]['adet']++;
        } else {
            $_SESSION['sepet'][$id] = [
                'id' => $id,
                'ad' => $ad,
                'fiyat' => $fiyat,
                'adet' => 1
            ];
        }
        jsonDon(['basarili' => true, 'adet' => count($_SESSION['sepet'])]);
        break;

    case 'sil':
        $id = $_GET['id'] ?? 0;
        if (isset($_SESSION['sepet'][$id])) {
            unset($_SESSION['sepet'][$id]);
        }
        jsonDon(['basarili' => true]);
        break;

    case 'guncelle':
        $id = $_GET['id'] ?? 0;
        $adet = (int)($_GET['adet'] ?? 1);
        if ($adet < 1) {
            unset($_SESSION['sepet'][$id]);
        } else {
            $_SESSION['sepet'][$id]['adet'] = $adet;
        }
        jsonDon(['basarili' => true]);
        break;

    case 'liste':
        jsonDon(array_values($_SESSION['sepet']));
        break;

    case 'temizle':
        $_SESSION['sepet'] = [];
        jsonDon(['basarili' => true]);
        break;

    default:
        jsonDon(['hata' => 'Geçersiz işlem'], 400);
}