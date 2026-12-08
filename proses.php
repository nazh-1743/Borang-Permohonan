
<?php
session_start();

$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$kelas = $_POST['kelas'];
$email = $_POST['email'];

// Session
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['kelas'] = $kelas;
$_SESSION['email'] = $email;

