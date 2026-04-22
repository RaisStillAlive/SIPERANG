<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Stok Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">



</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">SIPERANG</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="stokbarang.php">
                            <div class="sb-nav-link-icon"><i class="bi bi-basket-fill"></i></div>
                            Stok Barang
                        </a>
                        <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"></div>
                            Barang Masuk
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"></div>
                            Barang Keluar
                        </a>
                        <a class="nav-link" href="barangbaru.php">
                            <div class="sb-nav-link-icon"></div>
                            Pengajuan Barang Baru
                            </a>
                        <a class="nav-link" href="admin.php">
                            <div class="sb-nav-link-icon"></i></div>
                            Kelola Pengguna
                        </a>

                        <!-- <a class="nav-link" href="guide.php">
                            <div class="sb-nav-link-icon"></div>
                            Buku Pedoman
                        </a> -->
                        <br>
                        <a class="nav-link" href="logout.php">
                            <div class="sb-nav-link-icon"><i class="bi bi-box-arrow-left"></i></div>
                            Log Out
                        </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Laporan Stok Barang</h1>
                    <!-- Button to Open the Modal -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Barang
                            </button>
                            <a href="export.php" class="btn btn-info">
                                <div class="sb-nav-link-icon"><i class="bi bi-printer-fill"></i></div>
                            </a>

                        </div>
                        <div class="card-body">

                            <?php
                            $ambildatastok = mysqli_query($conn, "select * from stok where stok < 1");
                            while ($fetch = mysqli_fetch_array($ambildatastok)) {
                                $barang = $fetch['namabarang'];

                            ?>

                            <?php
                            }
                            ?>


                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Jenis Barang</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                        <th>Ubah</th>

                                    </tr>
                                </thead>


                                <tbody>
                                    <?php
                                    $ambilsemuadatastok = mysqli_query($conn, "select * from stok");
                                    $i = 1;
                                    while ($data = mysqli_fetch_array($ambilsemuadatastok)) {
                                        $kodebarang = $data['kodebarang'];
                                        $namabarang = $data['namabarang'];
                                        $jenisbarang = $data['jenisbarang'];
                                        $stok = $data['stok'];
                                        $satuan = $data['satuan'];
                                        $idb = $data['idbarang'];

                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $kodebarang; ?></td>
                                            <td><?= $namabarang; ?></td>
                                            <td><?= $jenisbarang; ?></td>
                                            <td><?= $stok; ?></td>
                                            <td><?= $satuan; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edit<?= $idb ?>">
                                                    Edit
                                                </button>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?= $idb; ?>">
                                                    Hapus
                                                </button>

                                            </td>
                                        </tr>

                                        <div class="modal fade" id="edit<?= $idb; ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Edit Barang </h4>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                                                    </div>

                                                    <!-- Modal body -->
                                                    <form method="post">
                                                        <div class="modal-body">
                                                            <div>
                                                                <label class="form-label"> Nama Barang</label>
                                                                <input type="text" name="namabarang" value="<?= $namabarang; ?>" class="form-control" required>
                                                            </div>  
                                                            <br>
                                                            <div>
                                                                <label class="form-label"> Kode Barang</label>
                                                                <input type="text" name="kodebarang" value="<?= $kodebarang; ?>" class="form-control" required>
                                                            </div>
                                                            <br>
                                                            <div>
                                                                <label class="form-label">Jenis Barang</label>
                                                                <select name="jenisbarang" id="action" class="form-control">
                                                                    <option value="ATK" <?= ($jenisbarang == "ATK") ? 'selected' : ''; ?>>ATK</option>
                                                                    <option value="Computer Supplies" <?= ($jenisbarang == "Computer Supplies") ? 'selected' : ''; ?>>Computer Supplies</option>
                                                                </select>
                                                            </div>
                                                            <br>
                                                            <div>
                                                                <label class="form-label"> Ubah Satuan</label>
                                                                <input type="text" name="satuan" value="<?= $satuan; ?>" class="form-control" required>
                                                            </div>
                                                            <br>
                                                            <input type="hidden" name="idb" value="<?= $idb; ?>">
                                                            <div>
                                                                <button type="submit" class="btn btn-primary" name="updatebarang">Submit</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="modal fade" id="delete<?= $idb; ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Hapus Barang</h4>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                                                    </div>

                                                    <!-- Modal body -->
                                                    <form method="post">
                                                        <div class="modal-body">
                                                            Apakah anda yakin ingin menghapus <?= $namabarang; ?>?
                                                            <input type="hidden" name="idb" value="<?= $idb; ?>">
                                                            <br>
                                                            <br>
                                                            <button type="submit" class="btn btn-danger" name="hapusbarang">Hapus</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                        </div>

                    <?php
                                    };

                    ?>

                    </tbody>
                    </table>
                    </div>
                </div>
        </div>
        </main>
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">

                <div class="text-muted"> Badan Pusat Statistik Kota Bogor 2024</div>

            </div>
        </footer>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
    <!-- The Modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
<!-- The Modal -->
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Barang</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <form method="post">
                <div class="modal-body">
                    <div>
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="namabarang" class="form-control" placeholder="Masukkan Nama Barang" required>
                    </div>
                    <br>
                    <div>
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kodebarang" class="form-control" placeholder="Masukkan Kode Barang " required>
                    </div>
                    <br>
                    <div>
                        <label class="form-label">Jenis Barang</label>
                        <select name="jenisbarang" id="action" class="form-control">
                            <option value="" disabled selected>Pilih Jenis Barang</option>
                            <option value="ATK">ATK</option>
                            <option value="Computer Supplies">Computer Supplies</option>
                        </select>
                    </div>
                    <br>
                    <div>
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Contoh: Buah, Rim, Dus, DLL  " required>
                    </div>
                    <br>
                    <div>
                        <button type="submit" class="btn btn-primary" name="addnewbarang">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</html>