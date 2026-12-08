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