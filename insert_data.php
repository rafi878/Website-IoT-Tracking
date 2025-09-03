<?php
// Koneksi ke database MySQL
$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "iot_tracking";   

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Cek apakah data dikirim menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data JSON dari request body
    $data = json_decode(file_get_contents("php://input"), true);

    // Validasi jika data ada
    if (isset($data['latitude'], $data['longitude'], $data['altitude'], $data['id_pendaki'], $data['status'])) {
        $latitude = $data['latitude'];
        $longitude = $data['longitude'];
        $altitude = $data['altitude'];
        $id_pendaki = $data['id_pendaki'];
        $status = $data['status']; 

        // Query untuk menyimpan data ke dalam tabel Lokasi_Pendaki
        $sql = "INSERT INTO Lokasi_Pendaki (id_pendaki, latitude, longitude, altitude, status) 
                VALUES (?, ?, ?, ?, ?)";

        // Persiapkan statement dan binding parameter
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("dddds", $id_pendaki, $latitude, $longitude, $altitude, $status);

            // Eksekusi query
            if ($stmt->execute()) {
                echo json_encode(["message" => "Data berhasil disimpan!"]);
            } else {
                echo json_encode(["error" => "Error inserting data: " . $stmt->error]);
            }

            // Tutup statement
            $stmt->close();
        } else {
            echo json_encode(["error" => "Error preparing statement: " . $conn->error]);
        }
    } else {
        echo json_encode(["error" => "Data tidak lengkap! Please check the data you are sending."]);
    }
} else {
    echo json_encode(["error" => "Invalid request method."]);
}

// Tutup koneksi
$conn->close();
?>
