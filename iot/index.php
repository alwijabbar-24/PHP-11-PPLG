<?php
echo "ON";

//koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "iot");

$sql = mysqli_query($koneksi, "SELECT * FROM led WHERE id = 1");
$data = mysqli_fetch_array($sql);
echo $data['status'];
