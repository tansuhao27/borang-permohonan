<?php
session_start();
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
            <label class="form-label">Nama Penuh</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan</label>
            <input type="text" name="no_kp" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="emel" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">No. Telefon</label>
            <input type="text" name="telefon" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Balik</label>
            <input type="date" name="tarikh_balik" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Kembali</label>
            <input type="date" name="tarikh_kembali" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Destinasi</label>
            <input type="text" name="destinasi" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan</label>
            <textarea name="sebab" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Submit</button>

    </form>

</body>
</html>