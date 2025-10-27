<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$db         = "dbborder";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $db);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";
}
?>
