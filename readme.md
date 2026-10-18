Hazırladığımız tüm bölümleri tek parça halinde, doğrudan README.md dosyanıza kopyalayıp yapıştırabileceğiniz biçimde derledim:

---

# Envanter Takip Sistemi

Vetaş Plastik için geliştirilen bu sistem, fabrikanın IT ve teknik envanterinin dijital ortamda yönetilmesini ve izlenmesini sağlar. Sistem, donanımların çalışma durumlarını ve stok detaylarını takip etmeyi sağlar.

## 🛠️ Özellikler

* **Çalışma Durumları ve Veri Bütünlüğü:** Envanter verileri kategorize edilerek normalize edilmiş ve veri bütünlüğü sağlanmıştır. Excel verileri SQL `INSERT` komut bloklarına dönüştürülerek veritabanı entegrasyonuna hazır hale getirilmiştir.
* **Veritabanı Uyumluluğu:** Geliştirilen veritabanı yapısı, hem Microsoft SQL Server hem de MySQL platformlarıyla tam uyumlu şekilde çalışır.
* **Yerel Sistem Entegrasyonu:** Şirket / PC lokalinde veritabanı ve sunucu entegrasyonu başarıyla gerçekleştirilmiştir.
* **Dinamik Web Arayüzü ve CRUD İşlemleri:** PHP ve MySQL/MS SQL bağlantısı sayesinde statik olmayan dinamik bir web arayüzü oluşturulmuş; kullanıcı dostu paneller üzerinden doğrudan veritabanı üzerinde ekipman ekleme, düzenleme, listeleme ve silme (CRUD) işlemleri sağlanmıştır.
* **Merkezi Envanter Yönetimi:** Adaptörden telefona, ağ aygıtlarından çevre birimlerine kadar 11 farklı kategorideki tüm donanımların tek arayüzden detaylı takibi.
* **Detaylı Arama ve Filtreleme:** Her sütun üzerinde bulunan arama/filtreleme kutucukları, büyük/küçük harf ve Türkçe karakter uyumluluğu ile esnek arama imkanı.
* **Parametrik Yapı:** Değerlerin `integer`, birimlerin ise `varchar` / `char` olarak esnek tanımlanabilmesi.

## 💻 Kullanılan Teknolojiler

* **Ön Uç:** HTML, CSS, JavaScript
* **Arka Uç:** PHP
* **Veritabanı:** MySQL / Microsoft SQL Server
* **Sunucu ve Veri Araçları:** XAMPP, phpMyAdmin, Microsoft Excel


>Bu proje, Vetaş Plastik fabrikasındaki IT süreçlerinde aktif olarak kullanılmaktadır.