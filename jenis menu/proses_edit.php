<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'], $_POST['nama_jenis'])) {
        header("location:index.php");
        exit;
    }

    $id = (int)$_POST['id'];
    if ($id <= 0) {
        header("location:index.php");
        exit;
    }

    $nama_jenis = mysqli_real_escape_string($koneksi, $_POST['nama_jenis']);

    $query = "UPDATE jenis_menu SET nama_jenis = '$nama_jenis' WHERE id_jenis = $id";

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        header("location:index.php");
        exit;
    } else {
        echo "Data Gagal diubah: " . htmlspecialchars(mysqli_error($koneksi));
        exit;
    }
?>