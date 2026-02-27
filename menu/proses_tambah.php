<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nama_menu'], $_POST['id_jenis'], $_POST['id_supplier'], $_POST['harga'], $_POST['stok'])) {
        header("location:form_tambah.php");
        exit;
    }

    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $id_jenis = (int)$_POST['id_jenis'];
    $id_supplier = (int)$_POST['id_supplier'];
    $harga = (float)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    // Handle file upload
    $nama_foto = '';
    if (!empty($_FILES['foto_menu']['name']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
        $nama_foto = basename($_FILES['foto_menu']['name']);
        $tmp_foto = $_FILES['foto_menu']['tmp_name'];
        $folder = "../fotomenu/";
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        move_uploaded_file($tmp_foto, $folder . $nama_foto);
    }

    $query = "INSERT INTO menu (nama_menu, id_jenis, id_supplier, harga, stok, foto_menu) 
              VALUES ('$nama_menu', $id_jenis, $id_supplier, $harga, $stok, '$nama_foto')";

    $tambah = mysqli_query($koneksi, $query);

    if ($tambah) {
        header("location:index.php");
        exit;
    }
    echo "Data Gagal ditambah: " . htmlspecialchars(mysqli_error($koneksi));
?>