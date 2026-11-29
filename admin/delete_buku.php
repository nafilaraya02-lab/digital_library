<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM books WHERE id_buku='$id'");

header("location:data_buku.php");
exit;
?>