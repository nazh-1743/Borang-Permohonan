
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

    if ($nama == '') {
        $errors['nama'] = "Nama penuh wajib diisi.";
    } elseif (preg_match('/[0-9]/', $nama)) {
        $errors['nama'] = "Nama tidak boleh mengandungi nombor.";
    }

    if ($matrik == '') {
        $errors['matrik'] = "Nombor matrik wajib diisi.";
    } elseif (!preg_match('/^[0-9]{8}$/', $matrik)) {
        $errors['matrik'] = "Nombor matrik mesti mengandungi 8 digit nombor.";
    }

    if ($kelas == '') {
        $errors['kelas'] = "Kelas wajib diisi.";
    }
    
    if ($email == '') {
        $errors['email'] = "E-mel wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format e-mel tidak sah.";
    }



    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;

        $conn->close();

        header("Location: index.php");
        exit();
    }

    $data = [
        'nama' => $nama,
        'matrik' => $matrik,
        'kelas' => $kelas,
        'email' => $email
        
    ];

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
