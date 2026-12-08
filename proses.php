<?php

session_start();

$conn = new mysqli("localhost", "root", "", "borangbalikkampung");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $no_kp = $_POST['no_kp'] ?? '';
    $emel = $_POST['emel'] ?? '';
    $telefon = $_POST['telefon'] ?? '';
    $tarikh_balik = $_POST['tarikh_balik'] ?? '';
    $tarikh_kembali = $_POST['tarikh_kembali'] ?? '';
    $destinasi = $_POST['destinasi'] ?? '';
    $sebab = $_POST['sebab'] ?? '';

    $errors = [];

    if ($nama == '') {
        $errors['nama'] = "Nama penuh wajib diisi.";
    } elseif (preg_match('/[0-9]/', $nama)) {
        $errors['nama'] = "Nama tidak boleh mengandungi nombor.";
    }

    if ($no_kp == '') {
        $errors['no_kp'] = "No. kad pengenalan wajib diisi.";
    } elseif (!preg_match('/^[0-9]{12}$/', $no_kp)) {
        $errors['no_kp'] = "No. KP mesti 12 digit dan tidak boleh mengandungi huruf.";
    }

    if ($emel == '') {
        $errors['emel'] = "E-mel wajib diisi.";
    } elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "Format e-mel tidak sah.";
    }

    if ($telefon == '') {
        $errors['telefon'] = "No. telefon wajib diisi.";
    } elseif (!preg_match('/^[0-9]{9,11}$/', $telefon)) {
        $errors['telefon'] = "No. telefon mesti 9 hingga 11 digit dan tidak boleh mengandungi huruf.";
    }

    if ($tarikh_balik == '') {
        $errors['tarikh_balik'] = "Tarikh balik wajib diisi.";
    }

    if ($tarikh_kembali == '') {
        $errors['tarikh_kembali'] = "Tarikh kembali wajib diisi.";
    } elseif ($tarikh_balik != '' && $tarikh_kembali < $tarikh_balik) {
        $errors['tarikh_kembali'] = "Tarikh kembali tidak boleh sebelum tarikh balik.";
    }

    if ($destinasi == '') {
        $errors['destinasi'] = "Destinasi wajib diisi.";
    }

    if ($sebab == '') {
        $errors['sebab'] = "Sebab permohonan wajib diisi.";
    }

    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;

        $_SESSION['old'] = $_POST;

        $_SESSION['permohonan'] = [
        'nama' => $nama,
        'no_kp' => $no_kp,
        'emel' => $emel,
        'telefon' => $telefon,
        'tarikh_balik' => $tarikh_balik,
        'tarikh_kembali' => $tarikh_kembali,
        'destinasi' => $destinasi,
        'sebab' => $sebab
        ];

        $data = [
        'nama' => $nama,
        'no_kp' => $no_kp,
        'emel' => $emel,
        'telefon' => $telefon,
        'tarikh_balik' => $tarikh_balik,
        'tarikh_kembali' => $tarikh_kembali,
        'destinasi' => $destinasi,
        'sebab' => $sebab
    ];


    setcookie(
        "permohonan",
        rawurlencode(json_encode($data)),
        time() + 300,
        "/"
    );

    $check = $conn->query("SELECT id FROM permohonan WHERE id = 1");

    if ($check->num_rows > 0) {

        $stmt = $conn->prepare("
            UPDATE permohonan SET
            nama = ?,
            no_kp = ?,
            emel = ?,
            telefon = ?,
            tarikh_balik = ?,
            tarikh_kembali = ?,
            destinasi = ?,
            sebab = ?
            WHERE id = 1
        ");

        $stmt->bind_param(
            "ssssssss",
            $nama,
            $no_kp,
            $emel,
            $telefon,
            $tarikh_balik,
            $tarikh_kembali,
            $destinasi,
            $sebab
        );

    } else {

        $stmt = $conn->prepare("
            INSERT INTO permohonan
            (id, nama, no_kp, emel, telefon,
            tarikh_balik, tarikh_kembali, destinasi, sebab)
            VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssss",
            $nama,
            $no_kp,
            $emel,
            $telefon,
            $tarikh_balik,
            $tarikh_kembali,
            $destinasi,
            $sebab
        );
    }

    $stmt->execute();

    $stmt->close();
    $conn->close();

        header("Location: index.php");
        exit();
    }

    header("Location: index.php");
    exit();

} else {

    header("Location: index.php");
    exit();

}

?>