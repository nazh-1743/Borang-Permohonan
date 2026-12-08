<?php
session_start();

$nama = $_SESSION['nama'] ?? "";
$matrik = $_SESSION['matrik'] ?? "";
$kelas = $_SESSION['kelas'] ?? "";
$email = $_SESSION['email'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borang Pelajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="d-flex justify-content-end mb-4">

            <a href="index.php?papar=session" class="btn btn-primary">
                Session
            </a>

            <a href="index.php?papar=cookies" class="btn btn-success">
                Cookies
            </a>

            <a href="index.php?papar=mysql" class="btn btn-warning">
                MySQL
            </a>

    </div>

<h2>Borang Maklumat Pelajar</h2>

<form action="proses.php" method="POST">

    Nama:
    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama) ?>">

    No Matrik:
    <input type="text" name="matrik" class="form-control" value="<?= htmlspecialchars($matrik) ?>">

    Kelas:
    <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($kelas) ?>">

    Email:
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">

    <br>
    <button type="submit" class="btn btn-primary">Submit</button>

</form>

</body>
</html>