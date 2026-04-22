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
        <title>kelola Pengguna</title>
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
                                <div class="sb-nav-link-icon"></div>
                                Pengajuan Barang Baru
                            </a>
                            <a class="nav-link" href="admin.php">
                                <div class="sb-nav-link-icon"><i class="bi bi-person-workspace"></i></div>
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
                        <h1 class="mt-4">Kelola Pengguna</h1>
                       <!-- Button to Open the Modal -->
                        <div class="card mb-4">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                    Tambah Pengguna                    
                                </button>
                            </div>
                            <div class="card-body">

                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Ubah</th>
                                        
                                        </tr>
                                    </thead>
                                    
                                    
                                    <tbody>
                                        <?php
                                        $ambilsemuadataadmin = mysqli_query($conn,"select * from user");
                                        $i = 1;
                                        while($data=mysqli_fetch_array($ambilsemuadataadmin)){
                                        $em = $data['email'];
                                        $role = $data['role'];
                                        $nip = $data['nip'];
                                        $nama = $data['nama'];
                                        $iduser = $data['iduser'];
                                        $pw = $data['password'];
                                        
                                        ?>
                                        <tr>
                                            <td><?=$i++;?></td>
                                            <td><?=$nip;?></td>
                                            <td><?=$nama;?></td>
                                            <td><?=$em;?></td>
                                            <td><?=$role;?></td>
                                            <td>
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edit<?=$iduser?>">
                                    Edit                    
                                </button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?=$iduser?>">
                                    Delete                    
                                </button>  
                                            </td>
                                        </tr>

            <div class="modal fade" id="edit<?=$iduser;?>">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Pengguna</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal body -->
                     <form method="post">
                    <div class="modal-body">
                        <div>
                            <label class="form-label">Ubah NIP</label>
                            <input type="text" name="nipadmin" value="<?=$nip;?>" class="form-control" required>
                        </div>
                         <br>
                        <div>
                            <label class="form-label">Ubah Nama </label>
                            <input type="text" name="namaadmin" value="<?=$nama;?>" class="form-control" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Ubah Role</label>
                            <select name="rolebaru" id="action" class="form-control">
                                <option value="pegawai" <?= ($role == "Pegawai") ? 'selected' : ''; ?>>Pegawai</option>
                                <option value="operator" <?= ($role == "Operator") ? 'selected' : ''; ?>>Operator</option>
                            </select>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Ubah Email</label>
                            <p><small class="text-muted"><i>*Email digunakan sebagai username untuk login</i></small></p>
                            <input type="email" name="emailadmin" value="<?=$em;?>" class="form-control" required>
                        </div>
                        <br>
                        <div>
                            <label class="form-label">Password baru</label>
                            <input type="password" name="passwordbaru" class="form-control" value="<?=$pw;?>">
                        </div>
                        <br>
                        <input type="hidden" name="id" value="<?=$iduser;?>">
                        <button type="submit" class="btn btn-primary" name="updateadmin">Submit</button>
                    </div>
                     </form>
                </div>
            </div>
        </div> 
            <div class="modal fade" id="delete<?=$iduser;?>">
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
                        Apakah anda yakin ingin menghapus <?=$em;?>? 
                        <input type="hidden" name="id" value="<?=$iduser;?>">
                        <br>
                        <br>
                    <button type="submit" class="btn btn-danger" name="hapusadmin">Hapus</button>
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

    </body>
    <!-- The Modal -->
    <div class="modal fade" id="myModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Pengguna</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                     <form method="post">
                        <div class="modal-body">
                            <div>
                                <label class="form-label">NIP</label>
                                <input type="text" name="nip" class="form-control" required>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Pilih Role</label>
                                <select name="role" id="action" class="form-control">
                                    <option value="" disabled selected>Pilih Role</option>
                                    <option value="Pegawai">Pegawai</option>
                                    <option value="Operator">Operator</option>
                                </select>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Email</label> <br>
                                <p><small class="text-muted"><i>*Email digunakan sebagai username untuk login</i></small></p>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <br>
                            <div>
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary" name="addnewadmin">Submit</button>
                        </div>
                     </form>
                </div>
            </div>
        </div>
</html>
