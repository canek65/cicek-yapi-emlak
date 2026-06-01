<?php
include 'db.php';

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM Listings WHERE id = ?";
    $params = array($id);
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if($stmt) {
        // Silme başarılıysa admin paneline geri dön
        header("Location: admin.html?delete=success");
        exit();
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
} else {
    die("Geçersiz ID.");
}
?>