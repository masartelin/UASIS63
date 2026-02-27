<?php 
    include_once("../koneksi.php");

    $idhapus = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($idhapus <= 0) {
        header("location:index.php");
        exit;
    }

    $qry = "DELETE FROM supplier WHERE id_supplier=" . $idhapus;
    $hapus = mysqli_query($koneksi, $qry);

    header("location:index.php");
    exit;
?>