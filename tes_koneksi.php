<?php
require_once "config/koneksi.php";

$database = new Koneksi();
$conn = $database->connect();

echo "Koneksi database berhasil!";
?>