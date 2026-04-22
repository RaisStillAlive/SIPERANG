<?php
require 'function.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="fonts_login/icomoon/style.css">
    <link rel="stylesheet" href="css_login/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css_login/bootstrap.min.css">
    
    <!-- Custom Style -->
    <link rel="stylesheet" href="css_login/style.css">

    <title>Halaman Login</title>
    <style>
      .form-container {
        margin-top: 30px;
      }
      .form-control {
        height: 50px;
        border-radius: 5px; /* Sudut melengkung */
        border: 1px solid #808080; /* Border abu-abu */
      }
      .btn-primary {
        height: 50px;
        font-size: 16px;
        border-radius: 5px; /* Sudut melengkung tombol */
      }
    </style>
  </head>
  <body>
    <div class="d-lg-flex half">
      <div class="bg order-1 order-md-2" style="background-image: url('images_login/bps.jpg');"></div>
      <div class="contents order-2 order-md-1">
        <div class="container">
          <div class="row align-items-center justify-content-center">
            <div class="col-md-7">
              <div class="mb-4">
                <h1>SIPERANG</h1>
                <h3>Sistem Persediaan Barang Berbasis Website BPS Kota Bogor</h3>
                <p class="mb-4">Login terlebih dahulu sebagai Operator atau Pegawai</p>
              </div>
              <form method="post" class="form-container">
                <div>
                  <label class="form-label">Email</label>
                  <input 
                    type="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="Masukan Email" 
                    required>
                </div>
                <br>
                <div>
                  <label class="form-label">Password</label>
                  <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Masukan Password" 
                    required>
                </div>
                <br>
                <div>
                  <button 
                    type="submit" 
                    name="user" 
                    class="btn btn-primary btn-block">
                    Login
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="js_login/jquery-3.3.1.min.js"></script>
    <script src="js_login/popper.min.js"></script>
    <script src="js_login/bootstrap.min.js"></script>
    <script src="js_login/main.js"></script>
  </body>
</html>
