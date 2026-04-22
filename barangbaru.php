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
        <title>Pengajuan Barang Baru</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>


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
                            <div class="sb-nav-link-icon"></div>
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
                            <div class="sb-nav-link-icon"><i class="bi bi-bag-plus"></i></div>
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
                        <h1 class="mt-4">Daftar Pengajuan Barang Baru</h1>
                       <!-- Button to Open the Modal -->
                        <div class="card mb-4">
                            <div class="card-header">
                            <a href="export_barangbaru.php" class="btn btn-info">
                                <div class="sb-nav-link-icon"><i class="bi bi-printer-fill"></i></div>
                            </a>

                        </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Barang</th>
                                            <th>Jenis Barang</th>
                                            <th>Pemohon</th>
                                            <th>Status</th>
                                            <th>Ubah</th>
                                    </thead>
                                    
                                    
                                    <tbody>
                                        <?php
                                        $ambilsemuadatastok = mysqli_query($conn,"select * from barangbaru");
                                        $i = 1;
                                        while($data=mysqli_fetch_array($ambilsemuadatastok)){
                                            $namabarangbaru = $data['namabarangbaru'];
                                            $jenisbarang = $data['jenisbarang'];
                                            $pengaju = $data['pengaju'];
                                            $status = $data['status'];
                                            $tanggal = $data['tanggal'];
                                            $idbaru = $data['idbarangbaru']; 

                                        ?>
                                        <tr>
                                            <td><?=$i++;?></td>
                                            <td><?=$tanggal;?></td>
                                            <td><?=$namabarangbaru;?></td>
                                            <td><?=$jenisbarang;?></td>
                                            <td><?=$pengaju;?></td>                                          
                                            <td><?=$status;?></td>                                          
                                            <td>
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#status<?=$idbaru?>">
                                        Status                    
                                        </button> 
                                            </td>                                          
                                        </tr>
            <div class="modal fade" id="status<?=$idbaru;?>">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Status </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <form method="post">
                        <div class="modal-body">
                            <div>
                                <label class="form-label">Pemohon</label>
                                <input type="text" name="pengaju" class="form-control" value="<?=$pengaju;?>" readonly>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="namabarangbaru" class="form-control" value="<?=$namabarangbaru;?>" readonly>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Status</label>
                                <p><small class="text-muted"><i>*Validasi status dan ubah secara berkala</i></small></p>
                                <select name="status" id="action" class="form-control">
                                    <option value="Belum Diterima" <?= ($status == "Belum Diterima") ? 'selected' : ''; ?>>Belum Diterima</option>
                                    <option value="Sedang Dibeli" <?= ($status == "Sedang Dibeli") ? 'selected' : ''; ?>>Sedang Dibeli</option>
                                    <option value="Sudah Ada" <?= ($status == "Sudah Ada") ? 'selected' : ''; ?>>Sudah Ada</option>
                                </select>
                            </div>
                            <br>
                            <input type="hidden" name="idbaru" value="<?=$idbaru;?>">
                            <!-- <input type="hidden" name="idk" value=""> -->
                            <button type="submit" class="btn btn-primary" name="updatestatusbaru">Submit</button>
                        </div>
                     </form>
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

    </body>
    <!-- The Modal -->
     
</html>
