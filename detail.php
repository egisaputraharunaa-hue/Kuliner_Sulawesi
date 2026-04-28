<?php

include 'koneksi.php';


$id = $_GET['id'];

$data = mysqli_query($koneksi,

"SELECT * FROM kuliner

WHERE id='$id'");

$d = mysqli_fetch_array($data);

?>


<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

<?php echo $d['nama_makanan']; ?>

</title>



<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}


body{

    font-family:Arial;

    background:#f4f4f4;
}






/* CONTAINER */

.container{

    width:90%;

    max-width:1000px;

    margin:50px auto;

    background:white;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}






/* IMAGE */

.container img{

    width:100%;

    height:450px;

    object-fit:cover;
}






/* CONTENT */

.content{

    padding:40px;
}






/* DAERAH */

.daerah{

    display:inline-block;

    background:orange;

    color:white;

    padding:8px 15px;

    border-radius:20px;

    margin-bottom:20px;
}






/* TITLE */

.content h1{

    margin-bottom:20px;

    color:#333;

    font-size:40px;
}






/* DESKRIPSI */

.content p{

    line-height:1.8;

    color:#555;

    font-size:18px;
}






/* BUTTON */

.btn{

    display:inline-block;

    margin-top:30px;

    background:#ff6600;

    color:white;

    padding:15px 25px;

    text-decoration:none;

    border-radius:10px;

    transition:0.3s;
}


.btn:hover{

    background:black;
}

</style>

</head>

<body>





<div class="container">



<img src="assets/img/<?php echo $d['gambar']; ?>">





<div class="content">



<span class="daerah">

<?php echo $d['daerah']; ?>

</span>





<h1>

<?php echo $d['nama_makanan']; ?>

</h1>





<p>

<?php echo $d['deskripsi']; ?>

</p>





<a href="index.php"

class="btn">

← Kembali

</a>





</div>



</div>





</body>
</html>