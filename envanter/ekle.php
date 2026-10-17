<?php
require_once 'baglan.php';


$kategoriSorgu = $db->query("SELECT * FROM ekipmankategori ORDER BY kategori_adi ASC");
$kategoriler = $kategoriSorgu->fetchAll(PDO::FETCH_ASSOC);

$mesaj = "";
$mesaj_tur = "";


if ($_POST) {
    try {
        $db->beginTransaction();

       
        $ekipmanSorgu = $db->prepare("INSERT INTO EKIPMANLAR (kategori_id, marka, model, seri_no) VALUES (?, ?, ?, ?)");
        $ekipmanSorgu->execute([
            $_POST['kategori_id'],
            $_POST['marka'],
            $_POST['model'],
            $_POST['seri_no']
        ]);
        
        // Eklenen son ekipmanın ID'sini alıyoruz
        $ekipman_id = $db->lastInsertId();

        
        $ozellikSorgu = $db->prepare("INSERT INTO EKIPMANOZELLIK (
            ekipman_id, depo, mac, ebat, tipi, gecikme_degeri, akim_turu,
            baglanti_turu1, baglanti_turu2, baglanti_turu3, baglanti_turu4, 
            baglanti_turu5, baglanti_turu6, baglanti_turu7, 
            deger1, birim1, deger2, birim2, deger3, birim3, deger4, birim4, deger5
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $ozellikSorgu->execute([
            $ekipman_id,
            $_POST['depo'],
            $_POST['mac'],
            $_POST['ebat'],
            $_POST['tipi'],
            $_POST['gecikme_degeri'],
            $_POST['akim_turu'],
            $_POST['baglanti_turu1'], $_POST['baglanti_turu2'], $_POST['baglanti_turu3'], $_POST['baglanti_turu4'],
            $_POST['baglanti_turu5'], $_POST['baglanti_turu6'], $_POST['baglanti_turu7'],
            $_POST['deger1'], $_POST['birim1'], 
            $_POST['deger2'], $_POST['birim2'], 
            $_POST['deger3'], $_POST['birim3'], 
            $_POST['deger4'], $_POST['birim4'], 
            $_POST['deger5']
        ]);

        $db->commit();
        $mesaj = "Yeni envanter başarıyla kaydedildi!";
        $mesaj_tur = "success";

    } catch (Exception $e) {
        $db->rollBack();
        $mesaj = "Kayıt eklenirken bir hata oluştu: " . $e->getMessage();
        $mesaj_tur = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Envanter Ekle - IT Envanter Takibi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { box-sizing: border-box; }
        body { 
            font-family: 'Inter', Arial, sans-serif; 
            margin: 0; 
            padding: 24px; 
            background-color: #f8fafc;
            color: #1e293b;
        }
        .container { max-width: 900px; margin: 0 auto; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h2 { font-size: 1.5rem; font-weight: 600; color: #059669; margin: 0; display: flex; align-items: center; gap: 10px; }
        .btn-back { background-color: #e2e8f0; color: #475569; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 500; transition: background 0.2s; }
        .btn-back:hover { background-color: #cbd5e1; }
        
        .alert {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .form-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 30px;
        }
        .section-title { font-size: 1.1rem; font-weight: 600; color: #0f172a; margin-top: 25px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #f1f5f9; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 9px 12px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; background-color: #ffffff; transition: all 0.2s ease;
        }
        input:focus, select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        .btn-submit {
            background-color: #025c3f; color: white; border: none; padding: 12px 24px; font-size: 14px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: inline-flex; align-items: center; gap: 8px; margin-top: 20px;
        }
        .btn-submit:hover { background-color: #10a774; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-flex">
            <h2><i class="fa-solid fa-square-plus text-success"></i> Yeni Envanter Ekle</h2>
            <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Listeye Dön</a>
        </div>

        <?php if (!empty($mesaj)): ?>
            <div class="alert alert-<?php echo $mesaj_tur; ?>">
                <i class="fa-solid fa-<?php echo ($mesaj_tur == 'success') ? 'circle-check' : 'circle-exclamation'; ?> fa-lg"></i>
                <span><?php echo $mesaj; ?></span>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form action="" method="POST">
                
                <!-- Temel Bilgiler -->
                <div class="section-title"><i class="fa-solid fa-circle-info me-1"></i> Temel Bilgiler</div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori_id">Kategori Seçimi</label>
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="">-- Kategori Seçiniz --</option>
                            <?php foreach ($kategoriler as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>"><?php echo $kat['kategori_adi']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="marka">Marka</label>
                        <input type="text" id="marka" name="marka" placeholder="Örn: Dell">
                    </div>
                    <div class="form-group">
                        <label for="model">Model</label>
                        <input type="text" id="model" name="model" placeholder="Örn: Latitude">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="seri_no">Seri Numarası</label>
                        <input type="text" id="seri_no" name="seri_no" placeholder="Seri no">
                    </div>
                    <div class="form-group">
                        <label for="depo">Depo (Zorunlu)</label>
                        <input type="text" id="depo" name="depo" required placeholder="Depo adı">
                    </div>
                    <div class="form-group">
                        <label for="mac">MAC Adresi</label>
                        <input type="text" id="mac" name="mac" placeholder="00:11:22...">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ebat">Ebat</label>
                        <input type="text" id="ebat" name="ebat" placeholder="Ebat bilgisi">
                    </div>
                    <div class="form-group">
                        <label for="tipi">Tipi</label>
                        <input type="text" id="tipi" name="tipi" placeholder="Tip">
                    </div>
                    <div class="form-group">
                        <label for="gecikme_degeri">Gecikme Değeri</label>
                        <input type="text" id="gecikme_degeri" name="gecikme_degeri" placeholder="Gecikme">
                    </div>
                    <div class="form-group">
                        <label for="akim_turu">Akım Türü</label>
                        <input type="text" id="akim_turu" name="akim_turu" placeholder="Akım türü">
                    </div>
                </div>

                <!-- Bağlantı Türleri -->
                <div class="section-title"><i class="fa-solid fa-network-wired me-1"></i> Bağlantı Türleri</div>
                
                <div class="form-row">
                    <div class="form-group"><label>Bağlantı 1</label><input type="text" name="baglanti_turu1"></div>
                    <div class="form-group"><label>Bağlantı 2</label><input type="text" name="baglanti_turu2"></div>
                    <div class="form-group"><label>Bağlantı 3</label><input type="text" name="baglanti_turu3"></div>
                    <div class="form-group"><label>Bağlantı 4</label><input type="text" name="baglanti_turu4"></div>
                </div>

                <div class="form-row">
                    <div class="form-group"><label>Bağlantı 5</label><input type="text" name="baglanti_turu5"></div>
                    <div class="form-group"><label>Bağlantı 6</label><input type="text" name="baglanti_turu6"></div>
                    <div class="form-group"><label>Bağlantı 7</label><input type="text" name="baglanti_turu7"></div>
                    <div class="form-group"></div>
                </div>

               
                <div class="section-title"><i class="fa-solid fa-sliders me-1"></i> Değer ve Birim Parametreleri</div>
                
                <div class="form-row">
                    <div class="form-group"><label>Değer 1</label><input type="number" name="deger1"></div>
                    <div class="form-group"><label>Birim 1</label><input type="text" name="birim1" maxlength="10"></div>
                    <div class="form-group"><label>Değer 2</label><input type="number" name="deger2"></div>
                    <div class="form-group"><label>Birim 2</label><input type="text" name="birim2" maxlength="10"></div>
                </div>

                <div class="form-row">
                    <div class="form-group"><label>Değer 3</label><input type="number" name="deger3"></div>
                    <div class="form-group"><label>Birim 3</label><input type="text" name="birim3" maxlength="10"></div>
                    <div class="form-group"><label>Değer 4</label><input type="number" name="deger4"></div>
                    <div class="form-group"><label>Birim 4</label><input type="text" name="birim4" maxlength="10"></div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="flex: 0.25;"><label>Değer 5</label><input type="number" name="deger5"></div>
                    <div class="form-group" style="flex: 0.75;"></div>
                </div>

                <!-- Kaydet Butonu -->
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-check"></i> Kaydı Ekle
                </button>

            </form>
        </div>
    </div>

</body>
</html>s