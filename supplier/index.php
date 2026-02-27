<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%); min-height: 100vh;">
    <?php
    include_once("../navbar.php");
    ?>

    <div class="container">
        <div class="row my-5">
            <div class="col-10 m-auto">
                <div class="card shadow-sm mb-5 border-0" style="background: white;">
                    <div class="card-header border-0" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
                        <b class="text-uppercase">SUPPLIER</b>
                        <a href="form_tambah.php" class="float-end btn btn-warning btn-sm"><i class="fa-solid fa-user-plus"></i> Tambah Supplier</a>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">ID Supplier</th>
                                    <th scope="col">Nama Supplier</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                #1. koneksi
                                include("../koneksi.php");

                                #2. menulikan query menampilkan data
                                $qry = "SELECT * FROM supplier ORDER BY id_supplier";

                                #3. menjalankan query
                                $tampil = mysqli_query($koneksi,$qry);

                                if (!$tampil) {
                                    echo '<tr><td colspan="4" class="text-danger">Error: ' . htmlspecialchars(mysqli_error($koneksi)) . '</td></tr>';
                                } elseif (mysqli_num_rows($tampil) == 0) {
                                    echo '<tr><td colspan="4" class="text-center text-muted">Belum ada data supplier. <a href="form_tambah.php">Tambah supplier</a></td></tr>';
                                } else {
                                // 4. looping hasil query
                                $nomor = 1;
                                while($data = mysqli_fetch_assoc($tampil)){
                                ?>
                                <tr>
                                    <th scope="row"><?=$nomor++?></th>
                                    <td><?=htmlspecialchars($data['id_supplier'])?></td>
                                    <td><?=htmlspecialchars($data['nama_supplier'])?></td>
                                    <td>
                                        <a href="detail.php?id=<?=(int)$data['id_supplier']?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-magnifying-glass"></i></a>
                                        <a href="formedit.php?id=<?=(int)$data['id_supplier']?>" class="btn btn-info btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <a href="proseshapus.php?id=<?=(int)$data['id_supplier']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus supplier ini?')"><i class="fa-solid fa-trash"></i></a>

                                        <!-- Modal Detail-->
                                        <div class="modal fade" id="exampleModal<?=(int)$data['id_supplier']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Supplier</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td>ID Supplier</td>
                                                        <th scope="row"><?=htmlspecialchars($data['id_supplier'])?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Nama Supplier</td>
                                                        <th scope="row"><?=htmlspecialchars($data['nama_supplier'])?></th>
                                                    </tr>
                                                    
                                                </tbody>
                                                </table>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                
                                            </div>
                                            </div>
                                        </div>
                                        </div>

                                        <!-- Modal Hapus-->
                                        <div class="modal fade" id="modalhapus<?=(int)$data['id_supplier']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Peringatan</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Yakin Supplier "<?=htmlspecialchars($data['nama_supplier'])?>" Ingin Dihapus?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="proseshapus.php?id=<?=(int)$data['id_supplier']?>" class="btn btn-danger">Hapus</a>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                }
                                }
                                ?>
                                
                            </tbody>
                        </table>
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