<?php
require 'function.php';
require 'cek.php'; 
?>
<html>
<head>
  <title>Pengajuan Barang Baru</title>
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
  <h2>Daftar Pengajuan Barang</h2>

  <div class="data-tables datatable-dark">
    <!-- Filter Tanggal dan Status -->
    <div class="row mb-3">
        <div class="col-md-4">
          <label for="filter-start-date">Tanggal:</label>
          <input type="date" id="filter-start-date" class="form-control">
        </div>
        <div class="col-md-4">
          <label for="filter-end-date">Tanggal Selesai:</label>
          <input type="date" id="filter-end-date" class="form-control">
        </div>
    </div>      

    <!-- Tabel Data -->
    <table id="mauexport">
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Nama Barang</th>
          <th>Jenis Barang</th>
          <th>Pemohon</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $ambilsemuadatastok = mysqli_query($conn, "SELECT * FROM barangbaru");
        $i = 1;
        while ($data = mysqli_fetch_array($ambilsemuadatastok)) {
          $idbaru = $data['idbarangbaru'];
          $tanggal = $data['tanggal'];
          $namabarangbaru = $data['namabarangbaru'];
          $jenisbarang = $data['jenisbarang'];
          $pengaju = $data['pengaju'];
        ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><?= $tanggal; ?></td>
          <td><?= $namabarangbaru; ?></td>
          <td><?= $jenisbarang; ?></td>
          <td><?= $pengaju; ?></td>
        </tr>
        <?php
        }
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
            'excel', 'print'
        ]
    });

    // Custom filter untuk rentang atau satu tanggal
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        var startDate = $('#filter-start-date').val();
        var endDate = $('#filter-end-date').val();
        var tableDate = data[1]; // Kolom tanggal berada di index 1 (disesuaikan dengan tabel Anda)

        if (tableDate) {
            // Konversi tanggal tabel ke objek Date
            var date = new Date(tableDate);
            // Konversi filter tanggal awal dan akhir ke objek Date
            var start = startDate ? new Date(startDate + 'T00:00:00') : null;
            var end = endDate ? new Date(endDate + 'T23:59:59') : null;

            // Logika untuk rentang tanggal
            if (start && end) {
                // Jika kedua tanggal dipilih
                return date >= start && date <= end;
            } else if (start) {
                // Jika hanya tanggal awal dipilih
                return date >= start;
            } else if (end) {
                // Jika hanya tanggal akhir dipilih
                return date <= end;
            }
        }

        return true; // Jika tidak ada filter, tampilkan semua data
    });

    // Event listener untuk input filter tanggal
    $('#filter-start-date, #filter-end-date').on('change', function () {
        table.draw(); // Perbarui tabel dengan filter aktif
    });
});
</script>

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