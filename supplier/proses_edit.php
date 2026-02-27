<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'], $_POST['nama_supplier'])) {
        header("location:index.php");
        exit;
    }

    $id = (int)$_POST['id'];
    if ($id <= 0) {
        header("location:index.php");
        exit;
    }

    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);

    $query = "UPDATE supplier SET nama_supplier = '$nama_supplier' WHERE id_supplier = $id";

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        header("location:index.php");
        exit;
    }
    echo "Data Gagal diupdate: " . htmlspecialchars(mysqli_error($koneksi));
?>