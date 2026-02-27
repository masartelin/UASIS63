<?php
    include("../koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'], $_POST['nama_menu'], $_POST['id_jenis'], $_POST['id_supplier'], $_POST['harga'], $_POST['stok'])) {
        header("location:index.php");
        exit;
    }

    $id = (int)$_POST['id'];
    if ($id <= 0) {
        header("location:index.php");
        exit;
    }

    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $id_jenis = (int)$_POST['id_jenis'];
    $id_supplier = (int)$_POST['id_supplier'];
    $harga = (float)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    // Handle file upload
    $nama_foto = '';
    $update_foto = false;
    
    if (!empty($_FILES['foto_menu']['name']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
        // Get existing photo to delete
        $qry_existing = "SELECT foto_menu FROM menu WHERE id_menu = $id";
        $result_existing = mysqli_query($koneksi, $qry_existing);
        $data_existing = mysqli_fetch_assoc($result_existing);
        
        if ($data_existing && !empty($data_existing['foto_menu'])) {
            $old_foto = "../fotomenu/" . $data_existing['foto_menu'];
            if (file_exists($old_foto)) {
                unlink($old_foto);
            }
        }
        
        $nama_foto = basename($_FILES['foto_menu']['name']);
        $tmp_foto = $_FILES['foto_menu']['tmp_name'];
        $folder = "../fotomenu/";
        
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        
        if (move_uploaded_file($tmp_foto, $folder . $nama_foto)) {
            $update_foto = true;
        }
    }

    // Build query
    if ($update_foto) {
        $query = "UPDATE menu SET nama_menu = '$nama_menu', id_jenis = $id_jenis, id_supplier = $id_supplier, 
                  harga = $harga, stok = $stok, foto_menu = '$nama_foto' WHERE id_menu = $id";
    } else {
        $query = "UPDATE menu SET nama_menu = '$nama_menu', id_jenis = $id_jenis, id_supplier = $id_supplier, 
                  harga = $harga, stok = $stok WHERE id_menu = $id";
    }

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        header("location:index.php");
        exit;
    } else {
        echo "Data Gagal diupdate: " . htmlspecialchars(mysqli_error($koneksi));
        exit;
    }
?>