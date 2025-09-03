<?php
include '../koneksi/koneksi.php';
$id = intval($_GET['id'] ?? 0);
$res = $conn->query("SELECT latitude, longitude FROM Lokasi_Pendaki WHERE id_pendaki=$id ORDER BY waktu DESC LIMIT 1");
if ($row = $res->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(['latitude' => 0, 'longitude' => 0]);
} 