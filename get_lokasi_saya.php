<?php
include 'koneksi/koneksi.php';
$id_pendaki = $_GET['id_pendaki'];
$sql = "SELECT * FROM lokasi_pendaki WHERE id_pendaki = '$id_pendaki' ORDER BY waktu DESC";
$result = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data); 