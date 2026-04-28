<?php

session_start();

include '../koneksi.php';



if(isset($_POST['login'])){


    $u = $_POST['username'];

    $p = $_POST['password'];



    $cek = mysqli_query($koneksi,

    "SELECT * FROM admin

    WHERE username='$u'

    AND password='$p'");



    if(mysqli_num_rows($cek)>0){


        $_SESSION['admin']=true;


        echo "

        <script>

        alert('Login berhasil!');

        window.location='dashboard.php';

        </script>

        ";


    }else{


        echo "

        <script>

        alert('Username atau Password salah!');

        </script>

        ";

    }

}

?>




<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>



<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}



body{

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    font-family:Arial;

    background:

    linear-gradient(
    rgba(0,0,0,0.6),
    rgba(0,0,0,0.6)
    ),

    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');

    background-size:cover;

    background-position:center;
}






/* LOGIN BOX */

.login-box{

    width:400px;

    background:rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    padding:40px;

    border-radius:25px;

    text-align:center;

    color:white;

    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}






/* TITLE */

.login-box h1{

    margin-bottom:10px;

    font-size:35px;
}


.login-box p{

    margin-bottom:30px;

    color:#ddd;
}






/* INPUT */

.input{

    width:100%;

    padding:15px;

    margin-bottom:20px;

    border:none;

    border-radius:12px;

    outline:none;

    background:rgba(255,255,255,0.2);

    color:white;
}


.input::placeholder{

    color:#eee;
}






/* BUTTON */

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:orange;

    color:white;

    font-size:16px;

    cursor:pointer;

    transition:0.3s;
}


.btn:hover{

    background:#ff6600;
}






/* FOOTER */

.footer{

    margin-top:20px;

    color:#ddd;

    font-size:14px;
}

</style>

</head>

<body>





<div class="login-box">


<h1>

🍜 Admin Login

</h1>



<p>

Website Kuliner Sulawesi

</p>





<form method="POST">



<input type="text"

name="username"

placeholder="Masukkan Username"

class="input"

required>





<input type="password"

name="password"

placeholder="Masukkan Password"

class="input"

required>





<button type="submit"

name="login"

class="btn">

LOGIN

</button>



</form>





<div class="footer">

© 2026 - Egi Saputra

</div>



</div>





</body>
</html>