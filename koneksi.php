<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    $koneksi = mysqli_connect('localhost','root','','Perpustakaan2');

    if (!$koneksi) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
?>