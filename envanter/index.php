<?php
require_once 'baglan.php';

// Silme isteği geldiyse
if (isset($_GET['sil_id'])) {
    $sil_id = intval($_GET['sil_id']);
    try {
        $db->beginTransaction();
        
        $db->prepare("DELETE FROM ekipmanozellik WHERE ekipman_id = ?")->execute([$sil_id]);
        $db->prepare("DELETE FROM ekipmanlar WHERE id = ?")->execute([$sil_id]);

        $db->commit();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $db->rollBack();
        echo "Silme hatası: " . $e->getMessage();
    }
}

$sorgu = $db->query("
    SELECT e.*, k.kategori_adi, o.* 
    FROM ekipmanlar e 
    JOIN ekipmankategori k ON e.kategori_id = k.id 
    JOIN ekipmanozellik o ON e.id = o.ekipman_id
");
$ekipmanlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>


<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>IT Envanter Takibi</title>
    <!-- Google Fonts ve FontAwesome ile modern görünüm -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
        }
        body { 
            font-family: 'Inter', Arial, sans-serif; 
            margin: 0; 
            padding: 24px; 
            background-color: #f8fafc;
            color: #1e293b;
        }

        
        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #067a55; 
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        
        .btn-ekle {
            background-color: #10b981;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }
        .btn-ekle:hover {
            background-color: #059669;
        }

       
        .btn-duzenle {
            background-color: #059669;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-duzenle:hover { background-color: #059669; }

        .btn-sil {
            background-color: #059669;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-sil:hover { background-color: #059669; }

        
        .table-container { 
            width: 100%; 
            overflow-x: auto; 
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            white-space: nowrap; 
        }

        th, td { 
            padding: 12px 14px; 
            text-align: left; 
            font-size: 13px; 
        }

        th { 
            background-color: #f1f5f9; 
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #cbd5e1;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        td {
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        
        tbody tr:hover {
            background-color: #f8fafc;
        }

        
        th input { 
            width: 100%; 
            padding: 6px 8px; 
            font-size: 12px; 
            box-sizing: border-box; 
            margin-top: 6px; 
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        th input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        
        .table-container::-webkit-scrollbar {
            height: 8px;
        }
        .table-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        .table-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .table-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body>

    
    <div class="header-area">
        <h2>IT Envanter Listesi</h2>
        <a href="ekle.php" class="btn-ekle">
            <i class="fa-solid fa-plus"></i> Yeni Envanter Ekle
        </a>
    </div>

    <div class="table-container">
        <table id="envanterTablosu">
            <thead>
                <tr>
                    <th>ID<br><input type="text" onkeyup="kolonAra(0, this)" placeholder="Ara..."></th>
                    <th>Kategori<br><input type="text" onkeyup="kolonAra(1, this)" placeholder="Ara..."></th>
                    <th>Marka<br><input type="text" onkeyup="kolonAra(2, this)" placeholder="Ara..."></th>
                    <th>Model<br><input type="text" onkeyup="kolonAra(3, this)" placeholder="Ara..."></th>
                    <th>Seri No<br><input type="text" onkeyup="kolonAra(4, this)" placeholder="Ara..."></th>
                    <th>Depo<br><input type="text" onkeyup="kolonAra(5, this)" placeholder="Ara..."></th>
                    <th>MAC<br><input type="text" onkeyup="kolonAra(6, this)" placeholder="Ara..."></th>
                    <th>Ebat<br><input type="text" onkeyup="kolonAra(7, this)" placeholder="Ara..."></th>
                    <th>Tipi<br><input type="text" onkeyup="kolonAra(8, this)" placeholder="Ara..."></th>
                    <th>Gecikme<br><input type="text" onkeyup="kolonAra(9, this)" placeholder="Ara..."></th>
                    <th>Akım Türü<br><input type="text" onkeyup="kolonAra(10, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 1<br><input type="text" onkeyup="kolonAra(11, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 2<br><input type="text" onkeyup="kolonAra(12, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 3<br><input type="text" onkeyup="kolonAra(13, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 4<br><input type="text" onkeyup="kolonAra(14, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 5<br><input type="text" onkeyup="kolonAra(15, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 6<br><input type="text" onkeyup="kolonAra(16, this)" placeholder="Ara..."></th>
                    <th>Bağlantı 7<br><input type="text" onkeyup="kolonAra(17, this)" placeholder="Ara..."></th>
                    <th>Değer 1<br><input type="text" onkeyup="kolonAra(18, this)" placeholder="Ara..."></th>
                    <th>Birim 1<br><input type="text" onkeyup="kolonAra(19, this)" placeholder="Ara..."></th>
                    <th>Değer 2<br><input type="text" onkeyup="kolonAra(20, this)" placeholder="Ara..."></th>
                    <th>Birim 2<br><input type="text" onkeyup="kolonAra(21, this)" placeholder="Ara..."></th>
                    <th>Değer 3<br><input type="text" onkeyup="kolonAra(22, this)" placeholder="Ara..."></th>
                    <th>Birim 3<br><input type="text" onkeyup="kolonAra(23, this)" placeholder="Ara..."></th>
                    <th>Değer 4<br><input type="text" onkeyup="kolonAra(24, this)" placeholder="Ara..."></th>
                    <th>Birim 4<br><input type="text" onkeyup="kolonAra(25, this)" placeholder="Ara..."></th>
                    <th>Değer 5<br><input type="text" onkeyup="kolonAra(26, this)" placeholder="Ara..."></th>
                    <th style="text-align: center;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ekipmanlar as $item): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><?php echo $item['kategori_adi']; ?></td>
                    <td><?php echo $item['marka']; ?></td>
                    <td><?php echo $item['model']; ?></td>
                    <td><?php echo $item['seri_no']; ?></td>
                    <td><?php echo $item['depo']; ?></td>
                    <td><?php echo $item['mac']; ?></td>
                    <td><?php echo $item['ebat']; ?></td>
                    <td><?php echo $item['tipi']; ?></td>
                    <td><?php echo $item['gecikme_degeri']; ?></td>
                    <td><?php echo $item['akim_turu']; ?></td>
                    <td><?php echo $item['baglanti_turu1']; ?></td>
                    <td><?php echo $item['baglanti_turu2']; ?></td>
                    <td><?php echo $item['baglanti_turu3']; ?></td>
                    <td><?php echo $item['baglanti_turu4']; ?></td>
                    <td><?php echo $item['baglanti_turu5']; ?></td>
                    <td><?php echo $item['baglanti_turu6']; ?></td>
                    <td><?php echo $item['baglanti_turu7']; ?></td>
                    <td><?php echo $item['deger1']; ?></td>
                    <td><?php echo $item['birim1']; ?></td>
                    <td><?php echo $item['deger2']; ?></td>
                    <td><?php echo $item['birim2']; ?></td>
                    <td><?php echo $item['deger3']; ?></td>
                    <td><?php echo $item['birim3']; ?></td>
                    <td><?php echo $item['deger4']; ?></td>
                    <td><?php echo $item['birim4']; ?></td>
                    <td><?php echo $item['deger5']; ?></td>
                    <td style="text-align: center; white-space: nowrap;">
                        <a href="duzenle.php?id=<?php echo $item['id']; ?>" class="btn-duzenle" title="Düzenle">
                            <i class="fa-solid fa-pen"></i> Düzenle
                        </a>
                        <a href="index.php?sil_id=<?php echo $item['id']; ?>" class="btn-sil" title="Sil" onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">
                            <i class="fa-solid fa-trash"></i> Sil
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

   
    <script>
    function turkceNormalize(metin) {
        return metin
            .toLocaleLowerCase('tr-TR')
            .replace(/ç/g, 'c')
            .replace(/ğ/g, 'g')
            .replace(/ı/g, 'i')
            .replace(/i/g, 'i')
            .replace(/İ/g, 'i')
            .replace(/ö/g, 'o')
            .replace(/ş/g, 's')
            .replace(/ü/g, 'u')
            .replace(/â/g, 'a')
            .replace(/î/g, 'i')
            .replace(/û/g, 'u');
    }

    function kolonAra(kolonIndex, inputElement) {
        var table, tr, td, i, j, txtValue;
        var hamFiltre = inputElement.value.trim();
        
        // Hem aranan kelimeyi hem de tablodaki veriyi Türkçe kurallarına göre sadeleştiriyoruz
        var filter = turkceNormalize(hamFiltre);
        table = document.getElementById("envanterTablosu");
        tr = table.getElementsByTagName("tr");

        var arananKelimeler = filter.split(/\s+/);

        for (i = 1; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[kolonIndex];
            if (td) {
                txtValue = turkceNormalize(td.textContent || td.innerText);
                
                var eşleşiyorMu = true;
                for (j = 0; j < arananKelimeler.length; j++) {
                    if (txtValue.indexOf(arananKelimeler[j]) === -1) {
                        eşleşiyorMu = false;
                        break;
                    }
                }

                if (eşleşiyorMu) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
    </script>
</body>
</html>