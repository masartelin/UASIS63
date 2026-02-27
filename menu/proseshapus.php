<?php 
    include_once("../koneksi.php");

    $idhapus = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($idhapus <= 0) {
        header("location:index.php");
        exit;
    }

    // Hapus foto menu jika ada
    $qry = "SELECT foto_menu FROM menu WHERE id_menu = $idhapus";
    $result = mysqli_query($koneksi, $qry);
    $data = mysqli_fetch_assoc($result);
    
    if ($data && !empty($data['foto_menu'])) {
        $lokasi_foto = "../fotomenu/" . $data['foto_menu'];
        if (file_exists($lokasi_foto)) {
            unlink($lokasi_foto);
        }
    }

    // Hapus data dari tabel menu
    $qry = "DELETE FROM menu WHERE id_menu = $idhapus";
    $hapus = mysqli_query($koneksi, $qry);

    if ($hapus) {
        header("location:index.php");
        exit;
    } else {
        echo "Data Gagal dihapus: " . htmlspecialchars(mysqli_error($koneksi));
        exit;
    }
?>