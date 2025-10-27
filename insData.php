<?php
include "connect.php";

// SQL untuk menambahkan satu data ke tabel barang
$sql = "INSERT INTO barang (id, nama, harga, jumlah, keterangan, foto) 
        VALUES (1, 'Aglonema Suksom', 40000, 10, 'Tanaman hias berdaun merah', 'aglonemaSuksom.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>