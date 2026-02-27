<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nama_jenis'])) {
        header("location:form_tambah.php");
        exit;
    }

    $nama_jenis = mysqli_real_escape_string($koneksi, $_POST['nama_jenis']);

    $query = "INSERT INTO jenis_menu (nama_jenis) VALUES ('$nama_jenis')";

    $tambah = mysqli_query($koneksi, $query);

    if ($tambah) {
        header("location:index.php");
        exit;
    }
    echo "Data Gagal ditambah: " . htmlspecialchars(mysqli_error($koneksi));
?>