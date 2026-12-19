<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'temanggung_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$id        = (int) $_POST['id'];
$nama_desa = $conn->real_escape_string($_POST['nama_desa']);
$nama_mata = $conn->real_escape_string($_POST['nama_mata']);
$kecamatan = $conn->real_escape_string($_POST['kecamatan']);
$point_x   = (float) $_POST['point_x'];
$point_y   = (float) $_POST['point_y'];

$sql = "UPDATE mata_air
        SET nama_desa = '$nama_desa',
            nama_mata = '$nama_mata',
            kecamatan = '$kecamatan',
            point_x   = $point_x,
            point_y   = $point_y
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    $conn->close();
    header('Location: ../index.php');
    exit();
} else {
    echo 'Error: ' . $sql . '<br>' . $conn->error;
}

$conn->close();
?>