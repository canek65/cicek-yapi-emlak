<?php
include 'db.php'; // Veritabanı bağlantısı

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Formdan gelen verileri değişkenlere atıyoruz
    // admin.html'deki <input name="..."> değerleriyle aynı olmalı
    $title    = isset($_POST['title']) ? $_POST['title'] : '';
    $price    = isset($_POST['price']) ? $_POST['price'] : 0;
    $location = isset($_POST['location']) ? $_POST['location'] : '';
    $image    = isset($_POST['image']) ? $_POST['image'] : '';
    $type     = isset($_POST['type']) ? $_POST['type'] : 'Satılık';
    $area     = isset($_POST['area']) ? $_POST['area'] : 0;

    // 2. ÖNEMLİ: Önce diziyi (params) tanımlıyoruz. 
    // Toplam 6 adet veri var.
    $params = array($title, $price, $location, $image, $type, $area);

    // 3. SQL Sorgusu
    // Dizide 6 veri olduğu için tam olarak 6 adet "?" (soru işareti) olmalı.
    $sql = "INSERT INTO Listings (title, price, location, image_url, type, area) VALUES (?, ?, ?, ?, ?, ?)";
    
    // 4. Sorguyu çalıştırıyoruz
    // Burada $params değişkeni yukarıda tanımlandığı için "Undefined variable" hatası biter.
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        // İşlem başarılıysa ilanlar sayfasına yönlendir
        header("Location: ilanlar.html?success=1");
        exit();
    } else {
        // Eğer hala hata verirse, SQL Server'ın döndürdüğü gerçek hatayı görelim
        echo "Veritabanı Hatası: <br>";
        die(print_r(sqlsrv_errors(), true));
    }
}
?>