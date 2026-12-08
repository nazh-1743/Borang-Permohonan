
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

// Cookies
setcookie("nama", $nama, time() + 86400, "/");
setcookie("matrik", $matrik, time() + 86400, "/");
setcookie("kelas", $kelas, time() + 86400, "/");
setcookie("email", $email, time() + 86400, "/");

// MySQL
$conn = new mysqli("localhost", "root", "", "fasa1");

$sql = "INSERT INTO pelajar (nama, matrik, kelas, email)
VALUES ('$nama', '$matrik', '$kelas', '$email')";

$conn->query($sql);

$conn->close();

header("Location: index.php");
?>
