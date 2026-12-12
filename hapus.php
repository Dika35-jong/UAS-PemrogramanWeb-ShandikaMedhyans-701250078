<?php
require_once "classes/Inventaris.php";

$inventaris = new Inventaris();

// Mengambil ID barang dari URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Memeriksa ID barang
if (!$id || $id <= 0) {
    die("ID barang tidak valid!");
}

// Menghapus barang
if ($inventaris->hapusBarang($id)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus barang!";
}
?>