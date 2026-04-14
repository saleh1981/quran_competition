<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "quran_competition";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) { die("فشل الاتصال: " . mysqli_connect_error()); }
mysqli_set_charset($conn, "utf8mb4");
?>