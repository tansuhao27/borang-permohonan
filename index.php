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

require 'borang.view.php';

?>

