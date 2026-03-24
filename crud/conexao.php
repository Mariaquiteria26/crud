<?php
$host = "localhost";
$banco = "infor2";
$user = "root";
$pass = "";

$conn = new PDO("mysql:host=$host;dbname=$banco", $user, $pass);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>

