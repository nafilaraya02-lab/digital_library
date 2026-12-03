<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username=? OR email=?");
mysqli_stmt_bind_param($query, "ss", $username, $username);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if ($data && (password_verify($password, $data['password']) || $password == $data['password'])) {

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    if ($data['role'] == 'admin') {
        header("location:admin/index.php");
    } else {
        header("location:user/index.php");
    }
    exit;

} else {
    header("location:login.php?pesan=gagal");
    exit;
}
?>
