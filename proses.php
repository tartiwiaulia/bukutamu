<?php
// include | require \ include_once | require_once
// yg di modul kode prosedural modul 7
// yg di buat secara objek
// hapus modular

require 'koneksi.php';

// blok kode untuk menyimpan data
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];  
    $komentar = $_POST['komentar'];

    $sql ="INSERT INTO tamu(nama,email,komentar)
            VALUES ('$nama','$email','$komentar')";
    $query = $koneksi->query($sql); //eksekusi perintah sql(query))
    if($query){
        echo "Berhasil menyimpan data";
        header('Location: index.php'); //mengalihkan ke halaman list.php
    }
    else {
        echo "Gagal menyimpan data";
    }    
}

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];  
    $komentar = $_POST['komentar'];
    $id = $_POST['id'];

    $sql ="UPDATE tamu SET nama='$nama',
            email='$email',
            komentar='$komentar'
            WHERE id= '$id'";
    $query = $koneksi->query($sql); //eksekusi perintah sql(query))
    if($query){
        echo "Berhasil menyimpan data";
        header('Location: index.php'); //mengalihkan ke halaman list.php
    }
    else {
        echo "Gagal menyimpan data";
    }    
}

// blok kode untuk hapus
if(isset($_GET['aksi']) == 'hapus'){
    $id = $_GET['id'];
    $query = $koneksi->query("DELETE FROM tamu WHERE id='$id'");

        if($query){
        // echo "Berhasil menyimpan data";
        header("Location:index.php");
    } else {
        echo "Gagal menghapus data!";
    }
}
?>
