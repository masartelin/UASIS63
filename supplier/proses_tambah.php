<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nama_supplier'])) {
        header("location:form_tambah.php");
        exit;
    }

    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);

    $query = "INSERT INTO supplier (nama_supplier) VALUES ('$nama_supplier')";

    $tambah = mysqli_query($koneksi, $query);

    if ($tambah) {
        header("location:index.php");
        exit;
    }
    echo "Data Gagal ditambah: " . htmlspecialchars(mysqli_error($koneksi));
?>