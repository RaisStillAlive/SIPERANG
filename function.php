<?php
session_start();

// Koneksi database
$conn = mysqli_connect("localhost", "root", "", "siperang");

if (isset($_POST['user'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query untuk cek user di database
    $cekdatabase = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
    $hitung = mysqli_num_rows($cekdatabase);

    if ($hitung > 0) {
        // Ambil data user
        $ambildatauser = mysqli_fetch_array($cekdatabase);
        $role = $ambildatauser['role'];
        $iduser = $ambildatauser['iduser'];

        // Set session
        $_SESSION['log'] = 'true';
        $_SESSION['iduser'] = $iduser; // Menyimpan ID user ke dalam sesi untuk digunakan di seluruh aplikasi

        // Redirect berdasarkan role
        if ($role == 'Operator') { 
            header('location:index.php'); 
        } else { 
            header('location:pegawai/index.php');
        }
    } else {
        echo 'Email atau password salah!';
    }
}

//nambah barang di persediaan barang
if(isset($_POST['addnewbarang'])){
    $namabarang = $_POST['namabarang'];
    $kodebarang = $_POST['kodebarang'];
    $satuan = $_POST['satuan'];
    $jenisbarang = $_POST['jenisbarang'];
    $stok = $_POST['stok'];

    $addtotable = mysqli_query($conn,"insert into stok (namabarang, kodebarang, satuan, jenisbarang, stok) values('$namabarang','$kodebarang','$satuan', '$jenisbarang', '$stok')");
    if($addtotable){
        header("location:stokbarang.php");
    }else{
        echo 'Gagal';
        header("location:stokbarang.php");
    }

};

if(isset($_POST['addpermintaan'])){
    $idbarangbaru = $_POST['idbarangbaru'];
    $namabarangbaru = $_POST['namabarangbaru'];
    $jenisbarang = $_POST['jenisbarang'];
    $pengaju = $_POST['pengaju'];
    $status = $_POST['status'];
    

    $addtotable = mysqli_query($conn,"insert into barangbaru (namabarangbaru, jenisbarang, pengaju, status) values('$namabarangbaru','$jenisbarang','$pengaju','$status')");
    if($addtotable){
        header("location:barangbaru.php");
    }else{
        echo 'Gagal';
        header("location:barangbaru.php");
    }

};

//nambah barang masuk
if(isset($_POST['barangmasuk'])){
    $barangnya = $_POST['barangnya'];
    $supplier = $_POST['supplier'];
    $jumlahbarangmasuk = $_POST['jumlahbarangmasuk'];

    $cekstokbarang = mysqli_query($conn,"select * from stok where idbarang= '$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstokbarang);

    $stoksekarang = $ambildatanya['stok'];
    $tambahkanstoksekarangdenganquantity = $stoksekarang+$jumlahbarangmasuk;

    $addtomasuk = mysqli_query($conn,"insert into barangmasuk (idbarang, supplier, jumlahbarangmasuk) values('$barangnya','$supplier','$jumlahbarangmasuk')");
    $updatestokmasuk = mysqli_query($conn,"update stok set stok ='$tambahkanstoksekarangdenganquantity' where idbarang='$barangnya'");
    if($addtomasuk&&$updatestokmasuk){
        header('location:masuk.php');
    }else {
        echo 'Gagal';
        header('location:masuk.php');
    }
}

if(isset($_POST['addbarangkeluar'])){
    $barangnya = $_POST['barangnya'];
    $kodebarangnya = $_POST['kodebarangnya'];
    $satuannya = $_POST['satuannya'];
    $penerima = $_POST['penerima'];
    $jumlahbarangkeluar =$_POST['jumlahbarangkeluar'];
    $diminta =$_POST['diminta'];
    $status =$_POST['status'];

    $cekstokbarang = mysqli_query($conn,"select * from stok where idbarang= '$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstokbarang);

    $stoksekarang = $ambildatanya['stok'];

        if($stoksekarang >= $jumlahbarangkeluar){

        $tambahkanstoksekarangdenganquantity = $stoksekarang-$jumlahbarangkeluar;

        $addtokeluar = mysqli_query($conn,"insert into barangkeluar (idbarang, diminta, jumlahbarangkeluar, penerima, status) values('$barangnya', '$diminta','$jumlahbarangkeluar','$penerima','$status')");
        $updatestokkeluar = mysqli_query($conn,"update stok set stok ='$tambahkanstoksekarangdenganquantity' where idbarang='$barangnya'");
        if($addtokeluar&&$updatestokmasuk){
            header('location:keluar.php');
        }else {
            echo 'Gagal';
            header('location:keluar.php');
        }
    } else{
        echo '
        <script>
        alert("Stok saat ini tidak mencukupi");
        window.location.href="keluar.php"
        </script>
        ';
    }
}


if(isset($_POST['updatebarang'])){
    $idb = $_POST['idb'];
    $namabarang = $_POST['namabarang'];
    $kodebarang = $_POST['kodebarang'];
    $jenisbarang = $_POST['jenisbarang'];
    $satuan = $_POST['satuan'];

   
        $update = mysqli_query($conn,"update stok set namabarang='$namabarang',kodebarang='$kodebarang',jenisbarang='$jenisbarang',satuan='$satuan' where idbarang = '$idb'");
        if($update){
            header('location:stokbarang.php');
        }else {
            echo 'Gagal';
            header('location:stokbarang.php');
        }
    };

if(isset($_POST['updatebarangbaru'])){
    $idbaru = $_POST['idbaru'];
    $namabarangbaru = $_POST['namabarangbaru'];
    $jenisbarang = $_POST['jenisbarang'];
    $pengaju = $_POST['pengaju'];

   
        $update = mysqli_query($conn,"update barangbaru set namabarangbaru='$namabarangbaru', jenisbarang='$jenisbarang',pengaju='$pengaju' where idbarangbaru = '$idbaru'");
        if($update){
            header('location:barangbaru.php');
        }else {
            echo 'Gagal';
            header('location:barangbaru.php');
        }
    };


if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb'];

    $hapus = mysqli_query($conn, "delete from stok where idbarang='$idb'");
    if($hapus){
        header('location:stokbarang.php');
    }else {
        echo 'Gagal';
        header('location:stokbarang.php');
    }
};

if(isset($_POST['hapusbarangbaru'])){
    $idbaru = $_POST['idbaru'];

    $hapus = mysqli_query($conn, "delete from barangbaru where idbarangbaru='$idbaru'");
    if($hapus){
        header('location:barangbaru.php');
    }else {
        echo 'Gagal';
        header('location:barangbaru.php');
    }
};

if(isset($_POST['updatebarangmasuk'])){
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $supplier = $_POST['supplier'];
    $jumlahbarangmasuk = $_POST['jumlahbarangmasuk'];


    $lihatstok = mysqli_query($conn, "select * from stok where idbarang='$idb'");
    $stoknya = mysqli_fetch_array($lihatstok);
    $stoksekarang = $stoknya['stok'];

    $qtysekarang = mysqli_query($conn,"select * from barangmasuk where idbarangmasuk='$idm'");
    $qtynya = mysqli_fetch_array($qtysekarang);
    $qtysekarang = $qtynya['jumlahbarangmasuk'];

    if($jumlahbarangmasuk>$qtysekarang){
        $selisih = $jumlahbarangmasuk-$qtysekarang;
        $kurangin = $stoksekarang+$selisih;
         $kurangistoknya = mysqli_query($conn, "update stok set stok='$kurangin' where idbarang='$idb'");
         $updatenya = mysqli_query($conn, "update barangmasuk set jumlahbarangmasuk= '$jumlahbarangmasuk', supplier='$supplier' where idbarangmasuk='$idm'");
         if($kurangistoknya&&$updatenya){
            header('location:masuk.php');
        }else {
            echo 'Gagal';
            header('location:masuk.php');   
         }
    }else {
        $selisih = $qtysekarang-$jumlahbarangmasuk;
        $kurangin = $stoksekarang- $selisih;
         $kurangistoknya = mysqli_query($conn, "update stok set stok='$kurangin' where idbarang='$idb'");
         $updatenya = mysqli_query($conn, "update barangmasuk set jumlahbarangmasuk= '$jumlahbarangmasuk', supplier='$supplier' where idbarangmasuk='$idm'");
         if($kurangistoknya&&$updatenya){
            header('location:masuk.php');   
        }else {
            echo 'Gagal';
            header('location:masuk.php');   
         }
    }
}

if(isset($_POST['hapusbarangmasuk'])){
    $idb = $_POST['idb'];
    $jumlahbarangmasuk = $_POST['jumlahbarangmasuk'];
    $idm = $_POST['idm'];

    $getdatastok = mysqli_query($conn,"select *  from stok where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastok);
    $stok = $data['stok'];

    $selisih = $stok-$jumlahbarangmasuk;

    $update = mysqli_query($conn,"update stok set stok='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn,"delete from barangmasuk where idbarangmasuk='$idm'");

    if($update&&$hapusdata){
        header('location:masuk.php');
    }else {
        header('location:masuk.php');
    }

}

if(isset($_POST['addstatus'])){
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $jumlahbarangkeluar = $_POST['jumlahbarangkeluar'];
    $status = $_POST['status'];


    $lihatstok = mysqli_query($conn, "select * from stok where idbarang='$idb'");
    $stoknya = mysqli_fetch_array($lihatstok);
    $stoksekarang = $stoknya['stok'];

    $qtysekarang = mysqli_query($conn,"select * from barangkeluar where idbarangkeluar='$idk'");
    $qtynya = mysqli_fetch_array($qtysekarang);
    $qtysekarang = $qtynya['jumlahbarangkeluar'];

    if($jumlahbarangkeluar>$qtysekarang){
        $selisih = $jumlahbarangkeluar-$qtysekarang;
        $kurangin = $stoksekarang-$selisih;
         $kurangistoknya = mysqli_query($conn, "update stok set stok='$kurangin' where idbarang='$idb'");
         $updatenya = mysqli_query($conn, "update barangkeluar set jumlahbarangkeluar= '$jumlahbarangkeluar', status='$status' where idbarangkeluar='$idk'");
         if($kurangistoknya&&$updatenya){
            header('location:keluar.php');
        }else {
            echo 'Gagal';
            header('location:keluar.php');   
         }
    }else {
        $selisih = $qtysekarang-$jumlahbarangkeluar;
        $kurangin = $stoksekarang + $selisih;
         $kurangistoknya = mysqli_query($conn, "update stok set stok='$kurangin' where idbarang='$idb'");
         $updatenya = mysqli_query($conn, "update barangkeluar set jumlahbarangkeluar= '$jumlahbarangkeluar', status='$status' where idbarangkeluar='$idk'");
         if($kurangistoknya&&$updatenya){
            header('location:keluar.php');   
        }else {
            echo 'Gagal';
            header('location:keluar.php');   
         }
    }
}


if(isset($_POST['updatebarangkeluar'])){
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $penerima = $_POST['penerima'];
    $diminta = $_POST['diminta'];

    $queryupdate = mysqli_query($conn,"update barangkeluar set penerima='$penerima',diminta='$diminta' where idbarangkeluar= '$idk'");

    if($queryupdate){
        header('location:keluar.php');

    }else {
        header('location:keluar.php');

    }
}

if(isset($_POST['updatestatusbaru'])){
    $idbaru = $_POST['idbaru'];
    $status = $_POST['status'];
    $namabarangbaru = $_POST['namabarangbaru'];
    $pengaju = $_POST['pengaju'];

    $queryupdate = mysqli_query($conn,"update barangbaru set pengaju='$pengaju', namabarangbaru='$namabarangbaru', status='$status' where idbarangbaru= '$idbaru'");

    if($queryupdate){
        header('location:barangbaru.php');

    }else {
        header('location:barangbaru.php');

    }
}

if(isset($_POST['hapusbarangkeluar'])){
    $idb = $_POST['idb'];  
    $jumlahbarangkeluar = $_POST['jumlahbarangkeluar'];
    $idk = $_POST['idk'];

    $getdatastok = mysqli_query($conn,"select *  from stok where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastok);
    $stok = $data['stok'];

    $selisih = $stok+$jumlahbarangkeluar;

    $update = mysqli_query($conn,"update stok set stok='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn,"delete from barangkeluar where idbarangkeluar='$idk'");

    if($update&&$hapusdata){
        header('location:keluar.php');
    }else {
        header('location:keluar.php');
    }

}

if(isset($_POST['addnewadmin'])){
    $email = $_POST['email'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $queryinsert = mysqli_query($conn, "insert into user (nip, nama, email, password, role) values ('$nip', '$nama','$email','$password','$role')");

    if($queryinsert){
        header('location:admin.php');

    }else{
        header('location:admin.php');
    }
}



if(isset($_POST['updateadmin'])){
    $nipbaru = $_POST['nipadmin'];
    $namabaru = $_POST['namaadmin'];
    $emailbaru = $_POST['emailadmin'];
    $passwordbaru = $_POST['passwordbaru'];
    $rolebaru = $_POST['rolebaru'];
    $idnya = $_POST['id'];

    $queryupdate = mysqli_query($conn,"update user set nip='$nipbaru', nama='$namabaru', email= '$emailbaru', password= '$passwordbaru', role= '$rolebaru' where iduser= '$idnya'");

    if($queryupdate){
        header('location:admin.php');

    }else {
        header('location:admin.php');

    }
}
    
if(isset($_POST['hapusadmin'])){
    $id = $_POST['id'];
    $quarydelete = mysqli_query($conn,"delete from user where iduser='$id'");

    if($querydelete){
        header('location:admin.php');

    }else {
        header('location:admin.php');

    }
}

if (isset($_POST['idbarang'])) {
    $idbarang = $_POST['idbarang'];
    $query = mysqli_query($conn, "SELECT stok FROM stok WHERE idbarang = '$idbarang'");
    $result = mysqli_fetch_assoc($query);
    echo $result['stok'] ?? 0; // Kembalikan stok atau 0 jika tidak ditemukan
}


?>