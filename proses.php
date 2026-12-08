
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $matrik = $_POST['matrik'] ?? '';
    $kelas = $_POST['kelas'] ?? ''; 
    $email = $_POST['email'] ?? '';

    $errors = [];

$ralat = [];

if ($nama == "") {
    $ralat['nama'] = "Sila isi nama";
}

if ($matrik == "") {
    $ralat['matrik'] = "Sila isi nombor matrik";
}

if ($kelas == "") {
    $ralat['kelas'] = "Sila isi kelas";
}

if ($email == "") {
    $ralat['email'] = "Sila isi email";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $ralat['email'] = "Email tidak lengkap";
} 

if (!empty($ralat)) {

    $_SESSION['ralat'] = $ralat;

    $_SESSION['lama'] = [
        'nama' => $nama,
        'matrik' => $matrik,
        'kelas' => $kelas,
        'email' => $email
    ];

    header("Location: index.php");
    exit();
}


// Session
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['kelas'] = $kelas;
$_SESSION['email'] = $email;

// Cookies
setcookie("nama", $nama, time() + 300, "/");
setcookie("matrik", $matrik, time() + 300, "/");
setcookie("kelas", $kelas, time() + 300, "/");
setcookie("email", $email, time() + 300, "/");

$conn = new mysqli("localhost", "root", "", "fasa1");

$sql = "INSERT INTO permohonan (id, nama, nokp, email)
VALUES (1, ?, ?, ?)
ON DUPLICATE KEY UPDATE
nama = VALUES(nama),
nokp = VALUES(nokp),
email = VALUES(email)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss", $nama, $nokp, $email);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: index.php");
exit();
