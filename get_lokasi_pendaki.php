<?php
include 'koneksi/koneksi.php';
$sql = "SELECT lp.*, p.nama FROM lokasi_pendaki lp JOIN pendaki p ON lp.id_pendaki = p.id ORDER BY lp.waktu DESC";
$result = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data); 