<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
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
                        <b class="text-uppercase">MENU</b>
                        <a href="form_tambah.php" class="float-end btn btn-warning btn-sm"><i class="fa-solid fa-user-plus"></i> Tambah Menu</a>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama Menu</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Supplier</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Stok</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // 1. koneksi
                                include("../koneksi.php");

                                // 2. query menampilkan data menu dengan JOIN
                                $qry = "SELECT menu.*, menu.id_menu AS menu_id, 
                                        jenis_menu.nama_jenis, 
                                        supplier.nama_supplier 
                                        FROM menu 
                                        LEFT JOIN jenis_menu ON menu.id_jenis = jenis_menu.id_jenis
                                        LEFT JOIN supplier ON menu.id_supplier = supplier.id_supplier
                                        ORDER BY menu.id_menu";

                                // 3. menjalankan query
                                $tampil = mysqli_query($koneksi, $qry);

                                if (!$tampil) {
                                    echo '<tr><td colspan="8" class="text-danger">Error: ' . htmlspecialchars(mysqli_error($koneksi)) . '</td></tr>';
                                } elseif (mysqli_num_rows($tampil) == 0) {
                                    echo '<tr><td colspan="8" class="text-center text-muted">Belum ada data menu. <a href="form_tambah.php">Tambah menu</a></td></tr>';
                                } else {
                                // 4. looping hasil query
                                $nomor = 1;
                                while($data = mysqli_fetch_assoc($tampil)){
                                ?>
                                <tr>
                                    <th scope="row"><?=$nomor++?></th>
                                    <td><?=htmlspecialchars($data['nama_menu'])?></td>
                                    <td><?=isset($data['nama_jenis']) ? htmlspecialchars($data['nama_jenis']) : '-'?></td>
                                    <td><?=isset($data['nama_supplier']) ? htmlspecialchars($data['nama_supplier']) : '-'?></td>
                                    <td>Rp <?=number_format($data['harga'], 0, ',', '.')?></td>
                                    <td><?=$data['stok']?></td>
                                    <td>
                                        <a href="detail.php?id=<?=(int)$data['menu_id']?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-magnifying-glass"></i></a>
                                        <a href="formedit.php?id=<?=(int)$data['menu_id']?>" class="btn btn-info btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <a href="proseshapus.php?id=<?=(int)$data['menu_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus menu ini?')"><i class="fa-solid fa-trash"></i></a>

                                        <!-- Modal Detail-->
                                        <div class="modal fade" id="exampleModal<?=(int)$data['menu_id']?>" tabindex="-1" aria-labelledby="exampleModalLabelDetail<?=$data['menu_id']?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabelDetail<?=$data['menu_id']?>">Detail Menu</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="2">
                                                            <?php if (!empty($data['foto_menu'])): ?>
                                                                <img src="../fotomenu/<?=$data['foto_menu']?>" height="150" alt="">
                                                            <?php else: ?>
                                                                <div class="text-muted">Tidak ada foto</div>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Nama Menu</td>
                                                        <th scope="row"><?=htmlspecialchars($data['nama_menu'])?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Jenis Menu</td>
                                                        <th scope="row"><?=isset($data['nama_jenis']) ? htmlspecialchars($data['nama_jenis']) : '-'?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Supplier</td>
                                                        <th scope="row"><?=isset($data['nama_supplier']) ? htmlspecialchars($data['nama_supplier']) : '-'?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Harga</td>
                                                        <th scope="row">Rp <?=number_format($data['harga'], 0, ',', '.')?></th>
                                                    </tr>
                                                    <tr>
                                                        <td>Stok</td>
                                                        <th scope="row"><?=$data['stok']?></th>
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
                                        <div class="modal fade" id="modalhapus<?=(int)$data['menu_id']?>" tabindex="-1" aria-labelledby="exampleModalLabelHapus<?=$data['menu_id']?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabelHapus<?=$data['menu_id']?>">Peringatan</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Yakin Menu "<?=htmlspecialchars($data['nama_menu'])?>" Ingin Dihapus?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="proseshapus.php?id=<?=(int)$data['menu_id']?>" class="btn btn-danger">Hapus</a>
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


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E5Vkvky7sQ2Q1L7Gv6a9mr4k+I2EhqKlq8SVTcwh4v0+0e8aFmknqBREB9JpJl8J8E9JfZvCJqQj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>