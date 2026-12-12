<?php
require_once __DIR__ . '/../config/koneksi.php';

class Inventaris {

    private $conn;

    public function __construct() {
        $database = new Koneksi();
        $this->conn = $database->connect();
    }

    // Menampilkan semua barang
    public function tampilBarang() {
        $sql = "SELECT * FROM barang ORDER BY id DESC";
        return $this->conn->query($sql);
    }

    // Menghitung total jenis barang
    public function totalJenisBarang() {
        $sql = "SELECT COUNT(*) AS total FROM barang";
        $result = $this->conn->query($sql);
        $data = $result->fetch_assoc();

        return $data['total'];
    }

    // Menghitung seluruh stok barang
    public function totalStokBarang() {
        $sql = "SELECT SUM(jumlah) AS total FROM barang";
        $result = $this->conn->query($sql);
        $data = $result->fetch_assoc();

        return $data['total'] ?? 0;
    }

    // Menambahkan barang
    public function tambahBarang($nama, $kategori, $jumlah, $harga, $tanggal) {

        if (trim($nama) === "" || trim($kategori) === "") {
            return false;
        }

        if (!is_numeric($jumlah) || $jumlah < 0 ||
            !is_numeric($harga) || $harga < 0) {
            return false;
        }

        $sql = "INSERT INTO barang
                (nama_barang, kategori, jumlah, harga, tanggal_masuk)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssids", $nama, $kategori, $jumlah, $harga, $tanggal);

        return $stmt->execute();
    }

    // Menghapus barang
    public function hapusBarang($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM barang WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Menentukan status stok
    public function statusStok($jumlah) {
        if ($jumlah == 0) {
            return "Habis";
        } elseif ($jumlah <= 5) {
            return "Menipis";
        } else {
            return "Tersedia";
        }
    }

    // Mengambil barang berdasarkan ID
    public function getBarangById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM barang WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Mengedit barang
    public function editBarang($id, $nama, $kategori, $jumlah, $harga, $tanggal) {
        $stmt = $this->conn->prepare(
            "UPDATE barang SET
            nama_barang = ?,
            kategori = ?,
            jumlah = ?,
            harga = ?,
            tanggal_masuk = ?
            WHERE id = ?"
        );

        $stmt->bind_param(
            "ssidsi",
            $nama,
            $kategori,
            $jumlah,
            $harga,
            $tanggal,
            $id
        );

        return $stmt->execute();
    }

    // Mencari barang berdasarkan nama
    public function cariBarang($keyword) {
        $keyword = "%" . $keyword . "%";

        $stmt = $this->conn->prepare(
            "SELECT * FROM barang
            WHERE nama_barang LIKE ?
            ORDER BY id DESC"
        );

        $stmt->bind_param("s", $keyword);
        $stmt->execute();

        return $stmt->get_result();
    }

    // Menutup koneksi database
    public function tutupKoneksi() {
        $this->conn->close();
    }

    // Menentukan keterangan kategori
    public function keteranganKategori($kategori) {
        switch ($kategori) {
            case "Elektronik":
                return "Peralatan Elektronik";

            case "Peralatan Kantor":
                return "Perlengkapan Kantor";

            case "Furniture":
                return "Perabotan";

            default:
                return "Kategori Lainnya";
        }
    }
}
?>