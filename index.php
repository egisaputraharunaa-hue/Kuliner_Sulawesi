<?php

include 'koneksi.php';



/* SEARCH & FILTER */

$cari = "";

$query = "SELECT * FROM kuliner";



/* FILTER */

if(isset($_GET['provinsi'])){

    $provinsi = $_GET['provinsi'];

    $query .= "

    WHERE daerah='$provinsi'

    ";

}



/* SEARCH */

if(isset($_GET['cari'])){

    $cari = $_GET['cari'];



    if(isset($_GET['provinsi'])){


        $query .= "

        AND

        (nama_makanan LIKE '%$cari%'

        OR daerah LIKE '%$cari%')

        ";


    }else{


        $query .= "

        WHERE

        nama_makanan LIKE '%$cari%'

        OR daerah LIKE '%$cari%'

        ";

    }

}



$data = mysqli_query($koneksi,$query);

?>



<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Kuliner Khas Sulawesi</title>

<link rel="stylesheet"
href="assets/style.css">

</head>

<body>





<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">

        🍜 Kuliner Sulawesi

    </div>



    <div class="menu">

        <a href="index.php">

            Home

        </a>


        <a href="#kuliner">

            Kuliner

        </a>


        <a href="admin/login.php">

            Admin

        </a>

    </div>

</div>






<!-- HERO -->

<div class="hero">

    <div class="hero-content">

        <h1>

            Jelajahi Kuliner Terbaik
            dari 6 Provinsi di Sulawesi

        </h1>



        <p>

            Temukan cita rasa khas
            tradisional Sulawesi
            yang kaya budaya dan rempah.

        </p>



        <a href="#kuliner"

        class="hero-btn">

            Jelajahi Sekarang

        </a>

    </div>

</div>







<!-- JUDUL -->

<h2 class="judul"

id="kuliner">

    Makanan Khas Sulawesi

</h2>








<!-- FILTER -->

<div class="filter">


<a href="index.php">

Semua

</a>



<a href="?provinsi=Sulawesi Selatan">

Sulawesi Selatan

</a>



<a href="?provinsi=Sulawesi Tengah">

Sulawesi Tengah

</a>



<a href="?provinsi=Sulawesi Utara">

Sulawesi Utara

</a>



<a href="?provinsi=Sulawesi Tenggara">

Sulawesi Tenggara

</a>



<a href="?provinsi=Gorontalo">

Gorontalo

</a>



<a href="?provinsi=Sulawesi Barat">

Sulawesi Barat

</a>


</div>









<!-- SEARCH -->

<div class="search-box">

<form method="GET" action="">


<input type="text"

name="cari"

value="<?php echo $cari; ?>"

placeholder="Cari makanan atau provinsi...">



<button type="submit">

Cari

</button>

</form>

</div>










<!-- CARD -->

<div class="container">


<?php while($d = mysqli_fetch_array($data)){ ?>


<div class="card">


<img src="assets/img/<?php echo $d['gambar']; ?>">



<div class="card-body">



<span class="daerah">

<?php echo $d['daerah']; ?>

</span>



<h3>

<?php echo $d['nama_makanan']; ?>

</h3>



<a href="detail.php?id=<?php echo $d['id']; ?>"

class="btn">

Lihat Detail

</a>



</div>



</div>


<?php } ?>


</div>










<!-- FOOTER -->

<div class="footer">

<h3>

Kuliner Sulawesi

</h3>



<p>

Website informasi makanan khas
terbaik dari berbagai daerah
di Sulawesi.

</p>



<small>

© 2026 - Egi Saputra

</small>

</div>





</body>
</html>