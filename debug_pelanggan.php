<?php
include 'koneksi.php';

// Cek struktur tabel pelanggan
$result = $koneksi->query("DESCRIBE pelanggan");

echo "<h3>Struktur Tabel Pelanggan - Rumah Fashion:</h3>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['Field']."</td>";
    echo "<td>".$row['Type']."</td>";
    echo "<td>".$row['Null']."</td>";
    echo "<td>".$row['Key']."</td>";
    echo "<td>".$row['Default']."</td>";
    echo "<td>".$row['Extra']."</td>";
    echo "</tr>";
}
echo "</table>";

// Cek isi tabel pelanggan
echo "<h3>Data Pelanggan - Rumah Fashion:</h3>";
$result = $koneksi->query("SELECT * FROM pelanggan");
if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Email</th><th>Nama</th><th>Telepon</th><th>Alamat</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id_pelanggan']."</td>";
        echo "<td>".$row['email_pelanggan']."</td>";
        echo "<td>".$row['nama_pelanggan']."</td>";
        echo "<td>".$row['telepon_pelanggan']."</td>";
        echo "<td>".$row['alamat_pelanggan']."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data pelanggan.";
}
?>