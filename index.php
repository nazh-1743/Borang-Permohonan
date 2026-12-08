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

    <label class="form-label">Nama:<span class="text-danger">*</span></label>
    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama ?? '') ?>">
    <small class="text-danger"><?=$ralat['nama'] ?? ''?></small>

    <label class="form-label">No Matrik:<span class="text-danger">*</span></label>
    <input type="text" name="matrik" class="form-control" value="<?= htmlspecialchars($matrik ?? '') ?>">
    <small class="text-danger"><?=$ralat['matrik'] ?? ''?></small>

    <label class="form-label">Kelas:<span class="text-danger">*</span></label>
    <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($kelas ?? '') ?>">
    <small class="text-danger"><?=$ralat['kelas'] ?? ''?></small>

    <label class="form-label">Email:<span class="text-danger">*</span></label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>">
    <small class="text-danger"><?=$ralat['email'] ?? ''?></small>

    <br>
    <button type="submit" class="btn btn-primary">Submit</button>

</form>

</body>
</html>