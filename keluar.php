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
        <title>Barang Keluar</title>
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
                                <div class="sb-nav-link-icon"><i class="bi bi-cart-dash"></i></div>
                                Barang Keluar 
                            </a>
                            <a class="nav-link" href="barangbaru.php">
                                <div class="sb-nav-link-icon"></div>
                                Pengajuan Barang Baru
                            </a>
                            <a class="nav-link" href="admin.php">
                                <div class="sb-nav-link-icon"></div>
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
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Laporan Barang Keluar</h1>
                        <div class="card mb-4">
                            <div class="card-header">
                            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                    Tambah Barang Keluar                     
                                </button> -->
                                <a href="export_keluar.php" class="btn btn-info"><div class="sb-nav-link-icon"><i class="bi bi-printer-fill"></i></div></a>
                                <!-- <div class="card-body">
                                    <p>Barang Keluar adalah permintaan barang yang diajukan oleh Pegawai. Operator bertugas untuk memvalidasi atau mengonfirmasi status permintaan barang tersebut.</p>
                                </div> -->
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Jenis Barang</th>
                                            <th>Jumlah Diminta</th>
                                            <th>Jumlah Disetujui</th>
                                            <th>Satuan</th>
                                            <th>Pemohon</th>
                                            <th>Status</th>
                                            <th>Ubah</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                    <?php
                                        $ambilsemuadatastok = mysqli_query($conn,"select * from barangkeluar k, stok s where s.idbarang = k.idbarang");
                                        $i = 1;
                                        while($data=mysqli_fetch_array($ambilsemuadatastok)){
                                        $idk = $data['idbarangkeluar'];
                                        $idb = $data['idbarang'];
                                        $tanggal = $data['tanggal']; 
                                        $kodebarang = $data['kodebarang'];
                                        $namabarang = $data['namabarang'];
                                        $satuan = $data['satuan'];
                                        $jenisbarang = $data['jenisbarang'];
                                        $diminta = $data['diminta'];
                                        $jumlahbarangkeluar= $data['jumlahbarangkeluar'];
                                        $penerima = $data['penerima'];                                        
                                        $status = $data['status'];                                        
                                        ?>
                                        <tr>
                                            <td><?=$i++;?></td>
                                            <td><?=$tanggal;?></td>
                                            <td><?=$kodebarang;?></td>
                                            <td><?=$namabarang;?></td>
                                            <td><?=$jenisbarang;?></td>
                                            <td><?=$diminta;?></td>
                                            <td><?=$jumlahbarangkeluar;?></td>
                                            <td><?=$satuan;?></td>
                                            <td><?=$penerima;?></td>
                                            <td><?=$status;?></td>
                                            
                                            <td>
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#status<?=$idk?>">
                                        Status                    
                                        </button>
                                        </td>
                                        </tr>

            <div class="modal fade" id="status<?=$idk;?>">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Permintaan Barang dan Status </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <form method="post">
                        <div class="modal-body">
                            <div>
                                <label class="form-label">Pemohon</label>
                                <input type="text" name="penerima" class="form-control" value="<?=$penerima;?>" readonly>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="namabarang" class="form-control" value="<?=$namabarang;?>" readonly>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Jumlah Diminta</label>
                                <input type="number" name="diminta" class="form-control" value="<?=$diminta;?>" readonly>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Jumlah Disetujui</label>
                                <p><small class="text-muted"><i>*Berikan jumlah barang yang disetujui</i></small></p>
                                <input type="number" name="jumlahbarangkeluar" class="form-control" value="<?=$jumlahbarangkeluar;?>" required>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Status</label>
                                <p><small class="text-muted"><i>*Validasi status permintaan barang</i></small></p>
                                <select name="status" id="action" class="form-control">
                                    <option value="Belum Menerima" <?= ($status == "Belum Menerima") ? 'selected' : ''; ?>>Belum Menerima</option>
                                    <option value="Sudah Menerima" <?= ($status == "Sudah Menerima") ? 'selected' : ''; ?>>Sudah Menerima</option>
                                </select>
                            </div>
                            <br>
                            <input type="hidden" name="idb" value="<?=$idb;?>">
                            <input type="hidden" name="idk" value="<?=$idk;?>">
                            <div>
                                <button type="submit" class="btn btn-primary" name="addstatus">Submit</button>
                            </div>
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
    </body>
   

</html>
