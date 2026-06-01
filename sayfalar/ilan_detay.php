<?php
include 'db.php';

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM Listings WHERE id = ?"; 
    $stmt = sqlsrv_query($conn, $sql, array($id));
    
    if ($stmt === false) { die(print_r(sqlsrv_errors(), true)); }
    
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    if (!$row) { die("İlan bulunamadı."); }
} else {
    die("Geçersiz İlan ID.");
}
?>