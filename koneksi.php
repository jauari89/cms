<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbnm = 'cms';

$conn = mysqli_connect($host, $user, $pass, $dbnm);

if (!$conn) {
    die('Server MySQL tidak terhubung.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>
