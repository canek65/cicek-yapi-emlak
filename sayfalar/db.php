<?php
$serverName = "127.0.0.1, 1433"; 
$connectionInfo = array(
    "Database" => "CicekYapiDB", 
    "UID" => "", 
    "PWD" => "", 
    "CharacterSet" => "UTF-8"
);
$conn = sqlsrv_connect($serverName, $connectionInfo);
if($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>