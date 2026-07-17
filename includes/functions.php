<?php
session_start();

function girisKontrol() {
    if (!isset($_SESSION['kullanici_id'])) {
        header('Location: /eczane/login.php');
        exit;//Eğer kullanıcı giriş yapmamışsa...
    }
}

function rolKontrol($gerekliRol) {
    if ($_SESSION['rol'] !== $gerekliRol && $_SESSION['rol'] !== 'eczaci') {
        header('Location: /eczane/dashboard.php');
        exit;
    }
}

function temizle($veri) {
    return htmlspecialchars(trim($veri), ENT_QUOTES, 'UTF-8');
}//Bu fonksiyon kullanıcıdan gelen veriyi temizlemek için yazılmış.

function jsonDon($data, $status = 200) {
    http_response_code($status);//Tarayıcıya veya API'yi kullanan uygulamaya hangi HTTP durum kodunun döneceğini ayarlar.
    //Örneğin:http_response_code(404);Sayfa bulunamadı
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}