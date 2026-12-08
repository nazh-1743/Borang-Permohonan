<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = [];

if (isset($_GET['papar'])) {

    if ($_GET['papar'] == 'session') {

        $data = $_SESSION['permohonan'] ?? [];

    } elseif ($_GET['papar'] == 'cookies') {

        $cookieData = $_COOKIE['permohonan'] ?? '';

        $data = json_decode(rawurldecode($cookieData), true) ?? [];

    } elseif ($_GET['papar'] == 'mysql') {

        $result = $conn->query(
            "SELECT * FROM permohonan WHERE id = 1"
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

 <div class="mb-3">
            <label class="form-label">Nama Penuh<span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" 
            value="<?php echo htmlspecialchars($old['nama'] ?? $data['nama'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['nama'] ?? ''); ?>
            </div>
</div>

 <div class="mb-3">
            <label class="form-label">No Matrik<span class="text-danger">*</span></label>
            <input type="text" name="matrik" class="form-control" 
            value="<?php echo htmlspecialchars($old['matrik'] ?? $data['matrik'] ?? ''); ?>">
    
            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['matrik'] ?? ''); ?>
            </div>
</div>

<div class="mb-3">
            <label class="form-label">Kelas<span class="text-danger">*</span></label>
            <input type="text" name="kelas" class="form-control" 
            value="<?php echo htmlspecialchars($old['kelas'] ?? $data['kelas'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['kelas'] ?? ''); ?>
            </div>
</div>

<div class="mb-3">
            <label class="form-label">Email<span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" 
            value="<?php echo htmlspecialchars($old['email'] ?? $data['email'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['email'] ?? ''); ?>
            </div>
</div>

    <br>
    <button type="submit" class="btn btn-primary">Submit</button>

</form>

</body>
</html>