<?php

$koneksi = mysqli_connect("localhost", "root", "", "iot");

$status = $_GET['status'];
if ($status == "ON") {
    $sql = mysqli_query($koneksi, "UPDATE led SET status = 'ON'");
} else { 
    $sql = mysqli_query($koneksi, "UPDATE led SET status = 'OFF'");
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KONTROL LED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
    <div class="d-flex flex-col justify-content-center align-items-center vh-100">
        <div class="text-center">
            <div>
                <h1>KONTROL LED DI ESP8266</h1>
                <p>Melalui jaringan lokal</p>
            </div>
            <div>
                <p>
                    <a href="?status=ON" class="btn btn-success btn-lg m-1">ON</a>
                </p>

                <p>
                    <a href="?status=OFF" class="btn btn-danger btn-lg m-1">OFF</a>
                </p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>