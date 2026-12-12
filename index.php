<?php
require_once "classes/Inventaris.php";

$inventaris = new Inventaris();

$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : "";

if ($keyword != "") {
    $dataBarang = $inventaris->cariBarang($keyword);
} else {
    $dataBarang = $inventaris->tampilBarang();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Sistem Pengelolaan Inventaris Barang</h3>
        </div>

        <div class="card-body">

            <a href="tambah.php" class="btn btn-success mb-3">
                + Tambah Barang
            </a>
            
<form method="GET" action="" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="cari"
            class="form-control"
            placeholder="Cari nama barang..."
            value="<?= htmlspecialchars($keyword); ?>"
        >

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="index.php" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Tanggal Masuk</th>
                            <th>Status Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    $no = 1;

                    if ($dataBarang && $dataBarang->num_rows > 0):
                        while ($barang = $dataBarang->fetch_assoc()):
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($barang['nama_barang']); ?></td>
                            <td><?= htmlspecialchars($inventaris->keteranganKategori($barang['kategori'])); ?></td>
                            <td><?= $barang['jumlah']; ?></td>
                            <td>Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                            <td><?= date("d-m-Y",strtotime($barang['tanggal_masuk'])); ?></td>
                            <td>
                                <?= $inventaris->statusStok($barang['jumlah']); ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $barang['id']; ?>"
                                class="btn btn-warning btn-sm">Edit</a>

                                <a href="hapus.php?id=<?= $barang['id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>