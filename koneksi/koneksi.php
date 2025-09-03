<?php
// Koneksi ke database MySQL
$servername = "localhost";  // Nama host, misalnya 'localhost'
$username = "root";         // Username MySQL
$password = "";             // Password MySQL
$dbname = "iot_tracking";   // Nama database

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Periksa data POST dan tampilkan jika kosong
if (isset($_POST['latitude']) && isset($_POST['longitude']) && isset($_POST['altitude']) && isset($_POST['id_pendaki']) && isset($_POST['status'])) {
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $altitude = $_POST['altitude'];
    $id_pendaki = $_POST['id_pendaki'];
    $status = $_POST['status']; 

    // Masukkan data ke dalam database
    $sql = "INSERT INTO Lokasi_Pendaki (id_pendaki, latitude, longitude, altitude, status) 
            VALUES ('$id_pendaki', '$latitude', '$longitude', '$altitude', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "Data berhasil disimpan";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // echo "Data tidak lengkap: " . json_encode($_POST);  // Debugging to check POST data
}
?>
