<?php
include_once("../koneksi.php");
$idedit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idedit <= 0) {
    header("location:index.php");
    exit;
}
$qry = "SELECT * FROM jenis_menu WHERE id_jenis=" . $idedit;
$edit = mysqli_query($koneksi, $qry);
$data = mysqli_fetch_assoc($edit);
if (!$data) {
    echo "Debug: ID = $idedit, Query = $qry, Error = " . mysqli_error($koneksi);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jenis Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9zB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
                        <b>FORM EDIT JENIS MENU</b>
                    </div>
                    <div class="card-body">
                        <form action="proses_edit.php" method="POST">
                            <input type="hidden" name="id" value="<?=htmlspecialchars($data['id_jenis'])?>">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nama Jenis</label>
                                <input value="<?=htmlspecialchars($data['nama_jenis'])?>" name="nama_jenis" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Contoh: Makanan, Minuman, Snack" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" id="exampleInputEmail1" rows="3"
                                    placeholder="Contoh: Berbagai macam makanan utama Indonesia">-</textarea>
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