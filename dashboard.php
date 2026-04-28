<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("location:login.php");

}

include '../koneksi.php';



$totalKuliner = mysqli_num_rows(

mysqli_query($koneksi,
"SELECT * FROM kuliner")

);


$totalProvinsi = mysqli_num_rows(

mysqli_query($koneksi,

"SELECT DISTINCT daerah FROM kuliner")

);


$totalAdmin = mysqli_num_rows(

mysqli_query($koneksi,
"SELECT * FROM admin")

);



$data = mysqli_query($koneksi,

"SELECT * FROM kuliner");

?>



<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>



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



/* SIDEBAR */

.sidebar{

    width:250px;

    height:100vh;

    background:linear-gradient(
    to bottom,
    #111,
    #333
    );

    position:fixed;

    padding:30px;

    color:white;
}



.sidebar h2{

    margin-bottom:40px;

    color:orange;
}



.sidebar a{

    display:block;

    color:white;

    text-decoration:none;

    margin-bottom:20px;

    padding:12px;

    border-radius:10px;

    transition:0.3s;
}



.sidebar a:hover{

    background:orange;
}






/* MAIN */

.main{

    margin-left:250px;

    padding:40px;
}






/* TOP */

.top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:30px;
}



.top h1{

    color:#333;
}



.jam{

    background:white;

    padding:15px 20px;

    border-radius:15px;

    box-shadow:0 5px 10px rgba(0,0,0,0.1);

    font-weight:bold;
}






/* WELCOME */

.welcome{

    background:linear-gradient(
    to right,
    orange,
    #ff6600
    );

    color:white;

    padding:30px;

    border-radius:20px;

    margin-bottom:30px;
}



.welcome h2{

    margin-bottom:10px;
}






/* BUTTON */

.tambah{

    display:inline-block;

    margin-top:20px;

    background:white;

    color:#ff6600;

    padding:12px 20px;

    text-decoration:none;

    border-radius:10px;

    font-weight:bold;
}






/* CARDS */

.cards{

    display:flex;

    gap:20px;

    margin-bottom:30px;

    flex-wrap:wrap;
}



.card{

    flex:1;

    min-width:200px;

    color:white;

    padding:30px;

    border-radius:20px;

    box-shadow:0 5px 15px rgba(0,0,0,0.2);

    transition:0.3s;
}



.card:hover{

    transform:translateY(-10px);
}



.orange{

    background:orange;
}



.blue{

    background:#3498db;
}



.green{

    background:#2ecc71;
}



.card h2{

    font-size:40px;

    margin-bottom:10px;
}






/* TABLE */

table{

    width:100%;

    background:white;

    border-collapse:collapse;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}



table th{

    background:orange;

    color:white;

    padding:15px;
}



table td{

    padding:15px;

    text-align:center;

    border-bottom:1px solid #ddd;
}






/* IMAGE */

table img{

    width:80px;

    height:60px;

    object-fit:cover;

    border-radius:10px;
}






/* BUTTON */

.edit{

    background:#3498db;

    color:white;

    padding:8px 12px;

    text-decoration:none;

    border-radius:8px;
}



.hapus{

    background:red;

    color:white;

    padding:8px 12px;

    text-decoration:none;

    border-radius:8px;
}

</style>

</head>

<body>





<!-- SIDEBAR -->

<div class="sidebar">

<h2>

🍜 Admin Panel

</h2>



<a href="dashboard.php">

Dashboard

</a>



<a href="tambah.php">

Tambah Kuliner

</a>



<a href="logout.php">

Logout

</a>

</div>








<!-- MAIN -->

<div class="main">





<div class="top">

<h1>

Dashboard Admin

</h1>



<div class="jam"
id="jam">

</div>

</div>








<!-- WELCOME -->

<div class="welcome">

<h2>

Selamat Datang Admin 👋

</h2>



<p>

Kelola data kuliner khas Sulawesi
dengan mudah dan modern.

</p>



<a href="tambah.php"

class="tambah">

+ Tambah Kuliner

</a>

</div>









<!-- STATISTIK -->

<div class="cards">



<div class="card orange">

<h2>

<?php echo $totalKuliner; ?>

</h2>

<p>

Total Kuliner

</p>

</div>





<div class="card blue">

<h2>

<?php echo $totalProvinsi; ?>

</h2>

<p>

Total Provinsi

</p>

</div>





<div class="card green">

<h2>

<?php echo $totalAdmin; ?>

</h2>

<p>

Total Admin

</p>

</div>



</div>










<!-- TABLE -->

<table>


<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama</th>

<th>Daerah</th>

<th>Aksi</th>

</tr>



<?php

$no = 1;

while($d = mysqli_fetch_array($data)){

?>


<tr>


<td>

<?php echo $no++; ?>

</td>



<td>

<img src="../assets/img/<?php echo $d['gambar']; ?>">

</td>



<td>

<?php echo $d['nama_makanan']; ?>

</td>



<td>

<?php echo $d['daerah']; ?>

</td>



<td>

<a href="edit.php?id=<?php echo $d['id']; ?>"

class="edit">

Edit

</a>



<a href="hapus.php?id=<?php echo $d['id']; ?>"

class="hapus"

onclick="return confirm('Yakin ingin menghapus data ini?')">

Hapus

</a>

</td>


</tr>


<?php } ?>


</table>





</div>







<script>

function waktu(){


    let t = new Date();


    document.getElementById("jam")
    .innerHTML =

    t.toLocaleTimeString();

}


setInterval(waktu,1000);

</script>





</body>
</html>