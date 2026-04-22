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
        <title>Permintaan Barang</title>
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
                                <div class="sb-nav-link-icon"></div>
                                Stok Barang
                            </a>
                           
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class="bi bi-cart-dash"></i></div>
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
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Permintaan Barang Keluar</h1>
                        <div class="card mb-4">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                    Tambah Permintaan Barang                     
                                </button>
                                <a href="../export_permintaan.php" class="btn btn-info"><div class="sb-nav-link-icon"><i class="bi bi-printer-fill"></i></div></a>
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
                                            $namabarang = $data['namabarang'];
                                            $kodebarang= $data['kodebarang'];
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
                                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edit<?=$idk?>">
                                        Edit                    
                                        </button>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?=$idk?>">
                                        Delete                    
                                        </button>  
                                        </td>
                                        </tr>

                                        <div class="modal fade" id="edit<?=$idk;?>">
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
                            <label class="form-label">Nama Pemohon</label>
                            <input type="text" name="penerima" value="<?=$penerima;?>" class="form-control" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="namabarang" value="<?=$namabarang;?>" class="form-control" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Jumlah Yang Diminta</label>
                            <input type="number" name="diminta" value="<?=$diminta;?>" class="form-control" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" value="<?=$satuan;?>" class="form-control" required>
                        </div>
                        <br>
                        <input type="hidden" name="idb" value="<?=$idb;?>">
                        <input type="hidden" name="idk" value="<?=$idk;?>">
                        <div>
                            <button type="submit" class="btn btn-primary" name="updatebarangkeluar">Submit</button>
                        </div>
                    </div>
                     </form>
                </div>
            </div>
        </div> 
            <div class="modal fade" id="delete<?=$idk;?>">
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
                        Apakah anda yakin ingin menghapus <?=$namabarang;?>? 
                        <input type="hidden" name="idb" value="<?=$idb;?>">
                        <input type="hidden" name="jumlahbarangkeluar" value="<?=$jumlahbarangkeluar;?>">
                        <input type="hidden" name="idk" value="<?=$idk;?>">
                        <br>
                        <br>
                    <button type="submit" class="btn btn-danger" name="hapusbarangkeluar">Hapus</button>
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
        <script src="../js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="../js/datatables-simple-demo.js"></script>
    </body>
    <?php
    // Fungsi untuk mengambil stok barang berdasarkan ID barang
    function getStokBarang($conn, $idbarang) {
        $query = mysqli_query($conn, "SELECT stok FROM stok WHERE idbarang = '$idbarang'");
        $result = mysqli_fetch_assoc($query);
        return $result['stok'] ?? 0; // Jika stok tidak ditemukan, kembalikan 0
    }
    ?>

    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Permintaan Barang</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <form method="post">
                    <div class="modal-body">
                        <!-- Dropdown Nama Barang -->
                        <div>
                            <label class="form-label">Nama Barang</label>
                            <select name="barangnya" id="barangnya" class="form-control" onchange="updateStokTersedia()">
                                <option value="" disabled selected>Pilih Barang</option>
                                <?php
                                $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM stok ORDER BY namabarang ASC");
                                while ($fetcharray = mysqli_fetch_array($ambilsemuadatanya)) {
                                    $namabarangnya = $fetcharray['namabarang'];
                                    $idbarangnya = $fetcharray['idbarang'];
                                ?>
                                    <option value="<?= $idbarangnya; ?>"><?= $namabarangnya; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <br>

                        <!-- Input Jumlah Barang dengan Stok Tersedia -->
                        <div>
                            <label class="form-label">Jumlah Yang Diminta</label>
                        </div>
                        <div class="input-group">
                            <input type="number" name="diminta" class="form-control" placeholder="Jumlah Yang Diminta" required>
                            <span class="input-group-text">
                                Stok Tersedia: <span id="stokTersedia">0</span>
                            </span>
                        </div>
                        <br>

                        <!-- Input Penerima -->
                        <div>
                            <label class="form-label">Pemohon</label>
                            <input type="text" name="penerima" class="form-control" placeholder="Nama Pemohon" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Status</label>
                            <p><small class="text-muted"><i>*Status permintaan akan divalidasi oleh Operator</i></small></p>
                            <select name="status" id="action" class="form-control">
                                <option value="Belum Menerima">Belum Diterima</option>
                            </select>
                        </div>
                        <br>
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary" name="addbarangkeluar">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script AJAX untuk Update Stok Tersedia -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        function updateStokTersedia() {
            const idBarang = $('#barangnya').val(); // Ambil ID barang yang dipilih
            if (idBarang) {
                $.ajax({
                    url: '../function.php', // File PHP untuk menangani permintaan stok
                    method: 'POST',
                    data: { idbarang: idBarang },
                    success: function(response) {
                        $('#stokTersedia').text(response); // Update stok tersedia di elemen
                    },
                    error: function() {
                        alert('Gagal mengambil stok barang. Silakan coba lagi.');
                    }
                });
            } else {
                $('#stokTersedia').text(0); // Reset stok jika tidak ada barang yang dipilih
            }
        }
    </script>


</html>
