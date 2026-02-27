<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Menu</title>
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
                        <b class="text-uppercase">JENIS MENU</b>
                        <a href="form_tambah.php" class="float-end btn btn-warning btn-sm"><i class="fa-solid fa-user-plus"></i> Tambah Jenis Menu</a>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">ID Jenis</th>
                                    <th scope="col">Nama Jenis</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>


                            <?php
// 2. menuliskan query menampilkan data (LEFT JOIN agar data tetap keluar meski jurusan/gelombang belum ada)
$qry = "SELECT * FROM jenis_menu ORDER BY id_jenis";

// 3. menjalankan query
$tampil = mysqli_query($koneksi, $qry);

if (!$tampil) {
    echo '<tr><td colspan="4" class="text-danger">Error: ' . htmlspecialchars(mysqli_error($koneksi)) . '</td></tr>';
} elseif (mysqli_num_rows($tampil) == 0) {
    echo '<tr><td colspan="4" class="text-center text-muted">Belum ada data jenis menu. <a href="form_tambah.php">Tambah jenis</a></td></tr>';
} else {
// 4. looping hasil query (mysqli_result harus pakai mysqli_fetch_assoc, bukan foreach)
$nomor = 1;
while($data = mysqli_fetch_assoc($tampil)){
?>
                                <tr>
                                    <th scope="row"><?=$nomor++?></th>
                                    <td><?=htmlspecialchars($data['id_jenis'])?></td>
                                    <td><?=htmlspecialchars($data['nama_jenis'])?></td>
                                    <td>
                                        <a href="detail.php?id=<?=(int)$data['id_jenis']?>" class="btn btn-sm" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; border: none;"><i class="fa-solid fa-magnifying-glass"></i></a>
                                        <a href="formedit.php?id=<?=(int)$data['id_jenis']?>" class="btn btn-sm" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border: none;"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <a href="proseshapus.php?id=<?=(int)$data['id_jenis']?>" class="btn btn-sm" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; border: none;" onclick="return confirm('Yakin ingin menghapus jenis menu ini?')"><i class="fa-solid fa-trash"></i></a>

                                        <!-- Modal Detail-->
                                        <div class="modal fade" id="exampleModal<?=(int)$data['id_jenis']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Jenis Menu</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td>ID Jenis</td>
                                                        <th scope="row"><?=htmlspecialchars($data['id_jenis'])?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Nama Jenis</td>
                                                        <th scope="row"><?=htmlspecialchars($data['nama_jenis'])?></th>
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
                                        <div class="modal fade" id="modalhapus<?=(int)$data['id_jenis']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Peringatan</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Yakin Jenis Menu "<?=htmlspecialchars($data['nama_jenis'])?>" Ingin Dihapus?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="proseshapus.php?id=<?=(int)$data['id_jenis']?>" class="btn btn-danger">Hapus</a>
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