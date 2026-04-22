<?php
require '../function.php';
require '../cek.php'; 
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
        <link href="../css/styles.css" rel="stylesheet" />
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
                                <div class="sb-nav-link-icon"><i class="bi bi-basket-fill"></i></div>
                                Stok Barang
                            </a>
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"></div>
                                Permintaan Barang
                            </a>
                            <a class="nav-link" href="barangbaru.php">
                                <div class="sb-nav-link-icon"></div>
                                Pengajuan Barang Baru
                            </a>
                            <!-- <a class="nav-link" href="guide.php">
                                <div class="sb-nav-link-icon"></div>
                                Buku Pedoman
                            </a> -->
                            <br>
                            <a class="nav-link" href="../logout.php">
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
                        <h1 class="mt-4">Stok Barang</h1>
                       <!-- Button to Open the Modal -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <a href="../export.php" class="btn btn-info">
                                    <div class="sb-nav-link-icon"><i class="bi bi-printer-fill"></i></div>
                                </a>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Jenis Barang</th>
                                            <th>Stok</th>
                                            <th>Satuan</th>   
                                        </tr>
                                    </thead>          
                                    <tbody>
                                        <?php
                                        $ambilsemuadatastok = mysqli_query($conn,"select * from stok");
                                        $i = 1;
                                        while($data=mysqli_fetch_array($ambilsemuadatastok)){
                                            $namabarang = $data['namabarang'];
                                            $kodebarang = $data['kodebarang'];
                                            $satuan = $data['satuan'];
                                            $jenisbarang = $data['jenisbarang'];
                                            $stok = $data['stok'];
                                            $idb = $data['idbarang']; 

                                        ?>
                                        <tr>
                                            <td><?=$i++;?></td>
                                            <td><?=$kodebarang;?></td>
                                            <td><?=$namabarang;?></td>
                                            <td><?=$jenisbarang;?></td>
                                            <td><?=$stok;?></td>
                                            <td><?=$satuan;?></td>                                          
                                        </tr>
                            </div> 
        
                                        <?php
                                        };

                                        ?>

                                    </tbody>
                                    
                                </table>
                                <a class="nav-link" href="barangbaru.php">
                                <div class="sb-nav-link-icon"></div>
                                Ingin mengajukan barang?
                            </a>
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
        <script src="../js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="../js/datatables-simple-demo.js"></script>
         <!-- The Modal -->

    </body>
    <!-- The Modal -->
</html>
