<?php
require 'function.php';
require 'cek.php'; 
?>

<html>
<head>
  <title>Permintaan Barang Keluar</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
</head>
<body>
<div class="container">
    <h2>Permintaan Barang Keluar</h2>
    <div class="data-tables datatable-dark">
        <div class="row mb-3">
            <div class="col-md-4">
              <label for="filter-start-date">Tanggal:</label>
              <input type="date" id="filter-start-date" class="form-control">
            </div>
            <!-- <div class="col-md-4">
              <label for="filter-end-date">Tanggal Selesai:</label>
              <input type="date" id="filter-end-date" class="form-control">
            </div> -->
            <div class="col-md-4">
                <label for="filter-status">Filter Status:</label>
                <select id="filter-status" name="status" class="form-control">
                  <option value="">Pilih Status</option>
                  <option value="Belum Menerima">Belum Menerima</option>
                  <option value="Sudah Menerima">Sudah Menerima</option>
                </select>
            </div>
        </div>        
            <!-- Masukkan table nya disini, dimulai dari tag TABLE -->
        <table id="mauexport">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Jenis Barang</th>
                    <th>Jumlah Diminta</th>
                    <th>Jumlah Disetujui*)</th>
                    <th>Satuan</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    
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
                    $kodebarang = $data['kodebarang'];
                    $jenisbarang = $data['jenisbarang'];
                    $diminta = $data['diminta'];
                    $jumlahbarangkeluar= $data['jumlahbarangkeluar'];
                    $satuan = $data['satuan'];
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

                </tr>
                </div> 

                <?php
                };

                ?>

            </tbody>
        </table>
        
    </div>
</div>
	
<script>
$(document).ready(function () {
  // Inisialisasi DataTables
  var table = $('#mauexport').DataTable({
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'print',
        text: 'Print',
        title: '',
        customize: function (win) {
          // Menambahkan margin keseluruhan pada dokumen cetak
          $(win.document.body).css({
            'margin': '50px 100px 100px 25px', // Margin keseluruhan (atas, bawah, kiri, kanan)
            'font-family': 'Arial, sans-serif', // Opsional: untuk memastikan font konsisten
          });

          // Menambahkan header
          $(win.document.body).prepend(`
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
              <!-- Logo di sisi kiri -->
              <div style="text-align: left;">
                <img src="images/logo1.jpg" alt="Logo" style="width:400px; height:auto;">
              </div>
              <!-- Teks nomor dan tahun di sisi kanan -->
              <div style="text-align: right;">
                <p style="margin: 0; font-size: 14px;">Nomor : .....................</p>
                <p style="margin: 0; font-size: 14px;">Tahun : ......................</p>
              </div>
            </div>

            <h3 style="text-align:center; font-size:18pt; font-weight: bold;">SURAT PERMINTAAN BARANG</h3>
            <h4 style="text-align:center; font-size:14pt; font-weight: bold;">ATK/CETAKAN/DLL</h4>
          `);

          // Menambahkan tanda tangan dengan teks NIP
          $(win.document.body).append(`
            <div style="margin-top: 25px;">
              <table style="width: 80%; margin: 0 auto; border: 0; border-collapse: collapse;">
                <tr>
                  <td colspan="5" style="text-align: center;">Setuju Dikeluarkan :</td>
                </tr>

                <tr>
                  <td style="width: 10%;"></td>
                  <td style="text-align: center; width: 30%;">Pengelola Persediaan/Tim Umum</td>
                  <td style="width: 10%;"></td>
                  <td style="text-align: center; width: 30%;">Ketua Tim/Pejabat Administrasi</td>
                  <td style="width: 10%;"></td>
                </tr>

                <tr>
                  <td></td>
                  <td colspan="1" style="text-align: center; height: 75px;"></td>
                  <td></td>
                  <td colspan="1" style="text-align: center; height: 75px;"></td>
                  <td></td>
                </tr>

                <tr>
                  <td></td>
                  <td style="text-align: center;">.........................................</td>
                  <td></td>
                  <td style="text-align: center;">.........................................</td>
                  <td></td>
                </tr>

                <tr>
                  <td></td>
                  <td style="text-align: left; padding-left: 75px;">NIP.</td>
                  <td></td>
                  <td style="text-align: left; padding-left: 75px;">NIP.</td>
                  <td></td>
                </tr>

                <tr>
                  <td colspan="5"></td>
                </tr>
              </table>
            </div>
          `);

          // Menambahkan elemen tambahan untuk PENGELUARAN BARANG
          $(win.document.body).append(`
            <div style="text-align: center; margin: 20px 0;">
              <div style="border-top: 1px solid black; width: 100%; margin-bottom: 5px;"></div>
              <p style="margin: 5px 0;">PENGELUARAN BARANG</p>
              <div style="border-top: 1px solid black; width: 100%; margin-top: 5px;"></div>
            </div>
          `);

          // Menambahkan tabel tanda tangan kedua di bawah teks "PENGELUARAN BARANG"
          $(win.document.body).append(`
            <div style="margin-top: 5px;">
              <table style="width: 80%; margin: 0 auto; border: 0; border-collapse: collapse;">
                <tr>
                  <td style="width: 10%;"></td>
                  <td style="text-align: center; width: 30%;">Petugas Gudang/Tim Umum</td>
                  <td style="width: 10%;"></td>
                  <td style="text-align: center; width: 30%;">Penerima Barang</td>
                  <td style="width: 10%;"></td>
                </tr>

                <tr>
                  <td></td>
                  <td colspan="1" style="text-align: center; height: 75px;"></td>
                  <td></td>
                  <td colspan="1" style="text-align: center; height: 75px;"></td>
                  <td></td>
                </tr>

                <tr>
                  <td></td>
                  <td style="text-align: center;">.........................................</td>
                  <td></td>
                  <td style="text-align: center;">.........................................</td>
                  <td></td>
                </tr>

                <tr>
                  <td></td>
                  <td style="text-align: left; padding-left: 75px;">NIP.</td>
                  <td></td>
                  <td style="text-align: left; padding-left: 75px;">NIP.</td>
                  <td></td>
                </tr>

                <tr>
                  <td colspan="5"></td>
                </tr>
              </table>
            </div>
          `);

          // Atur tabel lainnya
          $(win.document.body).find('table').css({
            'margin-top': '20px',
            'border-collapse': 'collapse',
            'width': '100%',
          });
        },


        exportOptions: {
          columns: [1, 2, 3, 5, 6, 7, 8] // Kolom yang diekspor
        
        },
        
      }
    ],
  });

  // Filter berdasarkan Status
  $('#filter-status').on('change', function () {
    var selectedStatus = $(this).val();
    if (selectedStatus) {
      table.column(9).search(selectedStatus).draw(); // Kolom status berada di index 8
    } else {
      table.column(9).search('').draw(); // Jika tidak ada filter, tampilkan semua data
    }
  });

  // Filter berdasarkan Rentang atau Satu Tanggal
  $('#filter-start-date, #filter-end-date').on('change', function () {
    table.draw(); // Gambar ulang tabel dengan filter aktif
  });

  // Custom filter untuk rentang atau satu tanggal
  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    var startDate = $('#filter-start-date').val();
    var endDate = $('#filter-end-date').val();
    var tableDate = data[1]; // Kolom tanggal berada di index 1

    if (tableDate) {
      var date = new Date(tableDate);
      var start = startDate ? new Date(startDate + 'T00:00:00') : null;
      var end = endDate ? new Date(endDate + 'T23:59:59') : null;

      if (start && end) {
        // Jika rentang tanggal dipilih
        return date >= start && date <= end;
      } else if (start) {
        // Jika hanya tanggal awal dipilih
        return date >= start && date <= new Date(start.getTime() + 24 * 60 * 60 * 1000 - 1);
      } else if (end) {
        // Jika hanya tanggal akhir dipilih
        return date >= new Date(end.getTime() - 24 * 60 * 60 * 1000 + 1) && date <= end;
      }
    }

    return true; // Jika tidak ada filter, tampilkan semua data
  });
});
</script>


<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>


</body>
</html>
