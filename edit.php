<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("location:login.php");

}

include '../koneksi.php';



$id = $_GET['id'];

$data = mysqli_query($koneksi,

"SELECT * FROM kuliner WHERE id='$id'");

$d = mysqli_fetch_array($data);




if(isset($_POST['update'])){


    $nama = $_POST['nama_makanan'];

    $daerah = $_POST['daerah'];

    $deskripsi = $_POST['deskripsi'];



    if($_FILES['gambar']['name'] != ""){


        $gambar = $_FILES['gambar']['name'];

        $tmp = $_FILES['gambar']['tmp_name'];



        move_uploaded_file(

            $tmp,

            "../assets/img/".$gambar

        );



        mysqli_query($koneksi,

        "UPDATE kuliner SET

        nama_makanan='$nama',

        daerah='$daerah',

        deskripsi='$deskripsi',

        gambar='$gambar'

        WHERE id='$id'");



    }else{


        mysqli_query($koneksi,

        "UPDATE kuliner SET

        nama_makanan='$nama',

        daerah='$daerah',

        deskripsi='$deskripsi'

        WHERE id='$id'");

    }



    echo "

    <script>

    alert('Data berhasil diupdate!');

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

<title>Edit Kuliner</title>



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

    color:#3498db;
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



.preview{

    width:100%;

    height:200px;

    object-fit:cover;

    border-radius:15px;

    margin-bottom:20px;
}



.btn{

    width:100%;

    padding:15px;

    border:none;

    background:#3498db;

    color:white;

    border-radius:10px;

    cursor:pointer;
}

</style>

</head>

<body>





<div class="box">


<h1>

Edit Kuliner

</h1>




<form method="POST"

enctype="multipart/form-data">



<input type="text"

name="nama_makanan"

value="<?php echo $d['nama_makanan']; ?>"

class="input"

required>





<input type="text"

name="daerah"

value="<?php echo $d['daerah']; ?>"

class="input"

required>





<textarea

name="deskripsi"

class="input"

required><?php echo $d['deskripsi']; ?></textarea>





<img src="../assets/img/<?php echo $d['gambar']; ?>"

class="preview">





<input type="file"

name="gambar"

class="input">





<button type="submit"

name="update"

class="btn">

Update Data

</button>



</form>



</div>



</body>
</html>