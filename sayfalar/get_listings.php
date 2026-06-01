<?php
header('Content-Type: application/json');
include 'db.php';

// SQL Server'dan tüm ilanları alıyoruz
$sql = "SELECT id, title, price, location, image_url, type, area FROM Listings ORDER BY id DESC";
$res = sqlsrv_query($conn, $sql);

$listings = [];
if ($res) {
    while($item = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
        $listings[] = $item;
    }
}
echo json_encode($listings);
?>