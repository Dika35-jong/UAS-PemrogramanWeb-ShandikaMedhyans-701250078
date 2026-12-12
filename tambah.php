<?php
require_once "classes/Inventaris.php";

$inventaris = new Inventaris();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama_barang"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $jumlah = $_POST["jumlah"] ?? "";
    $harga = $_POST["harga"] ?? "";
    $tanggal = $_POST["tanggal_masuk"] ?? "";

    if ($nama == "" || $kategori == "" || $tanggal == "") {
        $pesan = "Semua kolom wajib diisi!";

    } elseif (
        filter_var($jumlah, FILTER_VALIDATE_INT) === false ||
        $jumlah < 0
    ) {
        $pesan = "Jumlah harus berupa bilangan bulat dan tidak boleh negatif!";

    } elseif (!is_numeric($harga) || $harga < 0) {
        $pesan = "Harga harus berupa angka dan tidak boleh negatif!";

    } else {
        $tanggalObj = DateTime::createFromFormat('Y-m-d', $tanggal);

        if (!$tanggalObj || $tanggalObj->format('Y-m-d') !== $tanggal) {
            $pesan = "Tanggal masuk tidak valid!";

        } elseif (
            $inventaris->tambahBarang(
                $nama,
                $kategori,
                $jumlah,
                $harga,
                $tanggal
            )
        ) {
            header("Location: index.php");
            exit;

        } else {
            $pesan = "Gagal menyimpan barang!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Tambah Barang Inventaris</h3>
        </div>

        <div class="card-body">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Peralatan Kantor">Peralatan Kantor</option>
                        <option value="Furniture">Furniture</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah"
                        class="form-control" min="0" step="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga"
                        class="form-control" min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk"
                        class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Barang
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>