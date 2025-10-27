<?php
include "connect.php";

// SQL untuk membuat tabel barang
$sql = "CREATE TABLE IF NOT EXISTS barang (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(40) DEFAULT NULL,
    harga DOUBLE DEFAULT NULL,
    jumlah INT(11) DEFAULT NULL,
    keterangan VARCHAR(100) DEFAULT NULL,
    foto VARCHAR(200) DEFAULT NULL,
    PRIMARY KEY (id)
)";

// Mengeksekusi query
if ($conn->query($sql) === TRUE) {
    echo "Table 'barang' created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>