<?php 
    include_once("../koneksi.php");

    $idhapus = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($idhapus <= 0) {
        header("location:index.php");
        exit;
    }

    $qry = "DELETE FROM jenis_menu WHERE id_jenis=" . $idhapus;
    $hapus = mysqli_query($koneksi, $qry);

    header("location:index.php");
    exit;
?>