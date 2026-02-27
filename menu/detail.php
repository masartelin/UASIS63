<?php
include_once("../koneksi.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("location:index.php");
    exit;
}

$qry = "SELECT menu.*, menu.id_menu AS menu_id, 
        jenis_menu.nama_jenis, 
        supplier.nama_supplier 
        FROM menu 
        LEFT JOIN jenis_menu ON menu.id_jenis = jenis_menu.id_jenis
        LEFT JOIN supplier ON menu.id_supplier = supplier.id_supplier
        WHERE menu.id_menu = $id";

$result = mysqli_query($koneksi, $qry);
$data = mysqli_fetch_assoc($result);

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
    <title>Detail Menu</title>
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
                        <b>DETAIL MENU</b>
                        <a href="index.php" class="float-end btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <?php if (!empty($data['foto_menu'])): ?>
                                    <img src="../fotomenu/<?=htmlspecialchars($data['foto_menu'])?>" class="img-fluid rounded" alt="<?=htmlspecialchars($data['nama_menu'])?>">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <div class="text-muted">
                                            <i class="fa-solid fa-image fa-3x"></i>
                                            <p>Tidak ada foto</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150"><strong>Nama Menu</strong></td>
                                        <td><?=htmlspecialchars($data['nama_menu'])?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jenis Menu</strong></td>
                                        <td><?=isset($data['nama_jenis']) ? htmlspecialchars($data['nama_jenis']) : '-'?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Supplier</strong></td>
                                        <td><?=isset($data['nama_supplier']) ? htmlspecialchars($data['nama_supplier']) : '-'?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Harga</strong></td>
                                        <td class="text-success fw-bold">Rp <?=number_format($data['harga'], 0, ',', '.')?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Stok</strong></td>
                                        <td>
                                            <span class="badge bg-<?= $data['stok'] > 10 ? 'success' : ($data['stok'] > 0 ? 'warning' : 'danger') ?>">
                                                <?= $data['stok'] ?> pcs
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                                
                                <div class="mt-3">
                                    <a href="formedit.php?id=<?=$data['menu_id']?>" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-edit"></i> Edit
                                    </a>
                                    <a href="proseshapus.php?id=<?=$data['menu_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E5Vkvky7sQ2Q1L7Gv6a9mr4k+I2EhqKlq8SVTcwh4v0+0e8aFmknqBREB9JpJl8J8E9JfZvCJqQj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
