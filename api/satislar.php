case 'tamamla':
        $veri = json_decode(file_get_contents('php://input'), true);
        $sepet = $veri['sepet'] ?? [];
        $musteriId = $veri['musteri_id'] ?? null;

        if (empty($sepet)) {
            jsonDon(['hata' => 'Sepet boş!'], 400);
        }

        $toplam = 0;
        foreach ($sepet as $item) {
            $toplam += $item['fiyat'] * $item['adet'];
        }

        $stmt = $pdo->prepare("INSERT INTO satislar (kullanici_id, musteri_id, toplam_tutar) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['kullanici_id'], $musteriId, $toplam]);
        $satisId = $pdo->lastInsertId();

        foreach ($sepet as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO satis_detay (satis_id, urun_id, adet, birim_fiyat, toplam)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$satisId, $item['id'], $item['adet'], $item['fiyat'], $item['fiyat'] * $item['adet']]);
            $stmt = $pdo->prepare("UPDATE urunler SET stok = stok - ? WHERE id = ?");
            $stmt->execute([$item['adet'], $item['id']]);
        }

        jsonDon(['basarili' => true, 'satis_id' => $satisId, 'toplam' => $toplam]);
        break;