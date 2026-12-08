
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

    $data = [
        'nama' => $nama,
        'matrik' => $matrik,
        'kelas' => $kelas,
        'email' => $email
    ];

    $_SESSION['pelajar'] = $data;

    setcookie(
        "pelajar",
        rawurlencode(json_encode($data)),
        time() + 120,
        "/"
    );

    $check = $conn->query(
        "SELECT id FROM pelajar WHERE id = 1"
    );

    if (!$check) {
        die("SQL Error: " . $conn->error);
    }

    if ($check->num_rows > 0) {

        $stmt = $conn->prepare("
            UPDATE pelajar SET
            nama = ?,
            matrik = ?,
            kelas = ?,
            email = ?
            WHERE id = 1
        ");

    } else {

        $stmt = $conn->prepare("
            INSERT INTO pelajar
            (id, nama, matrik, kelas, email)
            VALUES (1, ?, ?, ?, ?)
        ");
    }

    if (!$stmt) {
        die("Prepare Error: " . $conn->error);
    }

    $stmt->bind_param(
        "ssss",
        $nama,
        $matrik,
        $kelas,
        $email
    );

    if (!$stmt->execute()) {
        die("Save Error: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();

} else {

    $conn->close();

    header("Location: index.php");
    exit();
}
?>