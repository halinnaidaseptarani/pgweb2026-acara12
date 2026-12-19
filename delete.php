<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'temanggung_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$id  = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$sql = "DELETE FROM mata_air WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    $conn->close();
    header('Location: index.php');
    exit();
} else {
    echo 'Error: ' . $sql . '<br>' . $conn->error;
}

$conn->close();
?>