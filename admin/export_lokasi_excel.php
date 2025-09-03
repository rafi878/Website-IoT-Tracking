<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=lokasi_pendaki.xls");
include '../koneksi/koneksi.php';

// Query data lokasi_pendaki join pendaki
$sql = "SELECT lp.*, p.nama FROM lokasi_pendaki lp JOIN pendaki p ON lp.id_pendaki = p.id ORDER BY lp.waktu DESC";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>";
echo "<tr><th>No</th><th>Nama Pendaki</th><th>Latitude</th><th>Longitude</th><th>Altitude</th><th>Waktu</th><th>Status</th></tr>";
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
    echo "<td>" . $row['latitude'] . "</td>";
    echo "<td>" . $row['longitude'] . "</td>";
    echo "<td>" . $row['altitude'] . "</td>";
    echo "<td>" . $row['waktu'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?> 