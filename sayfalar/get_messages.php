<?php
header('Content-Type: application/json');
include 'db.php';

// Messages tablosundaki tüm mesajları en yeni üste gelecek şekilde çekiyoruz
$sql = "SELECT MessageID, FullName, Email, Subject, MessageBody, SentDate FROM Messages ORDER BY SentDate DESC";
$res = sqlsrv_query($conn, $sql);

$messages = [];
if($res) {
    while($row = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
        // Tarih formatını okunabilir yapalım
        if ($row['SentDate'] instanceof DateTime) {
            $row['SentDate'] = $row['SentDate']->format('d.m.Y H:i');
        }
        $messages[] = $row;
    }
}
echo json_encode($messages);
?>