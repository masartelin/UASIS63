<?php
include_once("../koneksi.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("location:index.php");
    exit;
}

$qry = "SELECT * FROM supplier WHERE id_supplier = $id";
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
    <title>Detail Supplier</title>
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
                        <b>DETAIL SUPPLIER</b>
                        <a href="index.php" class="float-end btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-building fa-4x"></i>
                                        <p class="mt-2">Supplier</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150"><strong>ID Supplier</strong></td>
                                        <td><?=htmlspecialchars($data['id_supplier'])?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Supplier</strong></td>
                                        <td><?=htmlspecialchars($data['nama_supplier'])?></td>
                                    </tr>
                                </table>
                                
                                <div class="mt-3">
                                    <a href="formedit.php?id=<?=$data['id_supplier']?>" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-edit"></i> Edit
                                    </a>
                                    <a href="proseshapus.php?id=<?=$data['id_supplier']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus supplier ini?')">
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
