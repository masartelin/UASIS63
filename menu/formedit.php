<?php
include_once("../koneksi.php");
$idedit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idedit <= 0) {
    header("location:index.php");
    exit;
}
$qry = "SELECT * FROM menu WHERE id_menu=" . $idedit;
$edit = mysqli_query($koneksi, $qry);
$data = mysqli_fetch_assoc($edit);
if (!$data) {
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="background-color:#d1e6d4">
    <?php
    include_once("../navbar.php");
    ?>

    <div class="container">
        <div class="row my-5">
            <div class="col-8 m-auto">
                <div class="card shadow p-3 mb-5 bg-body-tertiary rounded">
                    <div class="card-header">
                        <b>FORM EDIT MENU</b>
                    </div>
                    <div class="card-body">
                        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?=htmlspecialchars($data['id_menu'])?>">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nama Menu</label>
                                <input value="<?=htmlspecialchars($data['nama_menu'])?>" name="nama_menu" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Contoh: Nasi Goreng" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Jenis Menu</label>
                                <select class="form-control" name="id_jenis" id="" required>
                                    <option value="">-Pilih Jenis Menu-</option>
                                    <?php 
                                        include_once('../koneksi.php');
                                        $qry_jenis = "SELECT * FROM jenis_menu";
                                        $data_jenis = mysqli_query($koneksi, $qry_jenis);
                                        while($item_jenis = mysqli_fetch_assoc($data_jenis)){
                                    ?>
                                    <option value="<?=$item_jenis['id_jenis']?>" <?=$data['id_jenis'] == $item_jenis['id_jenis'] ? 'selected' : ''?>><?=htmlspecialchars($item_jenis['nama_jenis'])?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Supplier</label>
                                <select class="form-control" name="id_supplier" id="" required>
                                    <option value="">-Pilih Supplier-</option>
                                    <?php 
                                        $qry_supplier = "SELECT * FROM supplier";
                                        $data_supplier = mysqli_query($koneksi, $qry_supplier);
                                        while($item_supplier = mysqli_fetch_assoc($data_supplier)){
                                    ?>
                                    <option value="<?=$item_supplier['id_supplier']?>" <?=$data['id_supplier'] == $item_supplier['id_supplier'] ? 'selected' : ''?>><?=htmlspecialchars($item_supplier['nama_supplier'])?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Harga</label>
                                <input value="<?=htmlspecialchars($data['harga'])?>" name="harga" type="number" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Contoh: 25000" min="0" step="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Stok</label>
                                <input value="<?=htmlspecialchars($data['stok'])?>" name="stok" type="number" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Contoh: 10" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Foto Menu</label>
                                <input name="foto_menu" accept="image/*" type="file" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                                <div id="emailHelp" class="form-text">Abaikan jika foto tidak diubah</div>
                                <?php if (!empty($data['foto_menu'])): ?>
                                    <div class="mt-2">
                                        <img src="../fotomenu/<?=htmlspecialchars($data['foto_menu'])?>" height="100" alt="">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>