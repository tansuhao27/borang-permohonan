<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $no_kp = $_POST['no_kp'] ?? '';
    $emel = $_POST['emel'] ?? '';
    $telefon = $_POST['telefon'] ?? '';
    $tarikh_balik = $_POST['tarikh_balik'] ?? '';
    $tarikh_kembali = $_POST['tarikh_kembali'] ?? '';
    $destinasi = $_POST['destinasi'] ?? '';
    $sebab = $_POST['sebab'] ?? '';

    header("Location: index.php");
    exit();

} else {

    header("Location: index.php");
    exit();

}

?>