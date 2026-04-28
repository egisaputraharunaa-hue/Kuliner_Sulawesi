<?php

include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,

"DELETE FROM kuliner WHERE id='$id'");

echo "

<script>

alert('Data berhasil dihapus!');

window.location='dashboard.php';

</script>

";

?>