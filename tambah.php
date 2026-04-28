<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("location:login.php");

}

include '../koneksi.php';



if(isset($_POST['simpan'])){


    $nama = $_POST['nama_makanan'];

    $daerah = $_POST['daerah'];

    $deskripsi = $_POST['deskripsi'];



    $gambar = $_FILES['gambar']['name'];

    $tmp = $_FILES['gambar']['tmp_name'];



    move_uploaded_file(

        $tmp,

        "../assets/img/".$gambar

    );



    mysqli_query($koneksi,

    "INSERT INTO kuliner

    (nama_makanan,daerah,deskripsi,gambar)

    VALUES

    ('$nama','$daerah','$deskripsi','$gambar')

    ");



    echo "

    <script>

    alert('Data berhasil ditambahkan!');

    window.location='dashboard.php';

    </script>

    ";

}

?>



<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Kuliner</title>



<style>

body{

    font-family:Arial;

    background:#f4f4f4;

    display:flex;

    justify-content:center;

    align-items:center;

    height:100vh;
}



.box{

    width:500px;

    background:white;

    padding:40px;

    border-radius:20px;

    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}



h1{

    text-align:center;

    margin-bottom:30px;

    color:orange;
}



.input{

    width:100%;

    padding:15px;

    margin-bottom:20px;

    border:none;

    background:#f1f1f1;

    border-radius:10px;
}



textarea{

    height:120px;

    resize:none;
}



.btn{

    width:100%;

    padding:15px;

    border:none;

    background:orange;

    color:white;

    border-radius:10px;

    cursor:pointer;
}

</style>

</head>

<body>





<div class="box">


<h1>

Tambah Kuliner

</h1>




<form method="POST"

enctype="multipart/form-data">



<input type="text"

name="nama_makanan"

placeholder="Nama Makanan"

class="input"

required>





<input type="text"

name="daerah"

placeholder="Daerah"

class="input"

required>





<textarea

name="deskripsi"

placeholder="Deskripsi"

class="input"

required>

</textarea>





<input type="file"

name="gambar"

class="input"

required>





<button type="submit"

name="simpan"

class="btn">

Simpan

</button>



</form>



</div>



</body>
</html>