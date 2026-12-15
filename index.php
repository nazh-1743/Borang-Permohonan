<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = [];

if (isset($_GET['papar'])) {

    if ($_GET['papar'] == 'session') {

        $data = $_SESSION['pelajar'] ?? [];

    } elseif ($_GET['papar'] == 'cookies') {

        $cookieData = $_COOKIE['pelajar'] ?? '';

        $data = json_decode(rawurldecode($cookieData), true) ?? [];

    } elseif ($_GET['papar'] == 'mysql') {

        $result = $conn->query(
            "SELECT * FROM pelajar WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }
    }
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

require 'borang.view.php';
?>

