<?php
require_once "classes/Inventaris.php";

$inventaris = new Inventaris();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID barang tidak valid!");
}

$stmt = $inventaris->getBarangById($id);
if (!$stmt) {
    die("Barang tidak ditemukan!");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama_barang"]);
    $kategori = trim($_POST["kategori"]);
    $jumlah = $_POST["jumlah"];
    $harga = $_POST["harga"];
    $tanggal = $_POST["tanggal_masuk"];

    if ($nama == "" || $kategori == "" || $tanggal == "") {
        $pesan = "Semua kolom wajib diisi!";
    } elseif (!is_numeric($jumlah) || $jumlah < 0) {
        $pesan = "Jumlah tidak valid!";
    } elseif (!is_numeric($harga) || $harga < 0) {
        $pesan = "Harga tidak valid!";
    } elseif ($inventaris->editBarang($id, $nama, $kategori, $jumlah, $harga, $tanggal)) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Gagal memperbarui barang!";
    }
}

$barang = $inventaris->getBarangById($id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3>Edit Barang Inventaris</h3>
        </div>

        <div class="card-body">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="<?= htmlspecialchars($barang['nama_barang']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control"
                           value="<?= htmlspecialchars($barang['kategori']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control"
                           min="0" value="<?= $barang['jumlah']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control"
                           min="0" step="0.01" value="<?= $barang['harga']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="<?= htmlspecialchars($barang['tanggal_masuk']); ?>" required>
                </div>

                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
</body>
</html>