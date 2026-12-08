<?php
session_start();

$conn = new mysqli("localhost", "root", "", "borangbalikkampung");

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Balik Kampung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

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

        <h1 class="text-center mb-4">
            Borang Permohonan Balik Kampung
        </h1>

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
            <label class="form-label">No. Kad Pengenalan<span class="text-danger">*</span></label>
            <input type="text" name="no_kp" class="form-control" 
            value="<?php echo htmlspecialchars($old['no_kp'] ?? $data['no_kp'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['no_kp'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email<span class="text-danger">*</span></label>
            <input type="email" name="emel" class="form-control" 
            value="<?php echo htmlspecialchars($old['emel'] ?? $data['emel'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['emel'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Telefon<span class="text-danger">*</span></label>
            <input type="text" name="telefon" class="form-control" 
            value="<?php echo htmlspecialchars($old['telefon'] ?? $data['telefon'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['telefon'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Balik<span class="text-danger">*</span></label>
            <input type="date" name="tarikh_balik" class="form-control" 
            value="<?php echo htmlspecialchars($old['tarikh_balik'] ?? $data['tarikh_balik'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['tarikh_balik'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Kembali<span class="text-danger">*</span></label>
            <input type="date" name="tarikh_kembali" class="form-control" 
            value="<?php echo htmlspecialchars($old['tarikh_kembali'] ?? $data['tarikh_kembali'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['tarikh_kembali'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Destinasi<span class="text-danger">*</span></label>
            <input type="text" name="destinasi" class="form-control" 
            value="<?php echo htmlspecialchars($old['destinasi'] ?? $data['destinasi'] ?? ''); ?>">

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['destinasi'] ?? ''); ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan<span class="text-danger">*</span></label>
            <textarea name="sebab" class="form-control" rows="3"><?php echo htmlspecialchars($old['sebab'] ?? $data['sebab'] ?? ''); ?></textarea>

            <div class="text-danger small">
                <?php echo htmlspecialchars($errors['sebab'] ?? ''); ?>
            </div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Submit</button>

        </form>

    </div>

</body>
</html>