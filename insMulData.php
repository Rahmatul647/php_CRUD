<?php
include "connect.php";

// SQL untuk menambahkan beberapa data sekaligus
$sql  = "INSERT INTO barang (id, nama, harga, jumlah, keterangan, foto) VALUES 
         (2, 'Aglonema RoDud Anjamani', 65000, 10, 'Daun merah kehijauan', 'aglonemaRoDudAnjamani.jpg'),
         (3, 'Aglonema Venus', 65000, 10, 'Daun hijau bercorak merah', 'aglonemaVenus.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "Multiple records created successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>