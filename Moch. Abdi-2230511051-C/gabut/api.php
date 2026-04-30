<?php
// Izinkan akses dari mana saja (CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

// Konfigurasi Database XAMPP
$host = "localhost";
$user = "root";       // Default user XAMPP
$pass = "";           // Default password XAMPP (kosong)
$db   = "db_gabut";   // Nama database yang akan kita buat

// Mencoba koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // === MENGAMBIL DATA LEADERBOARD (TOP 10) ===
    // Mengambil 10 skor tertinggi, urut dari yang terbesar
    $sql = "SELECT nama, skor FROM leaderboard ORDER BY skor DESC LIMIT 10";
    $result = $conn->query($sql);
    
    $data = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    echo json_encode($data);

} elseif ($method === 'POST') {
    // === MENYIMPAN SKOR BARU ===
    $data = json_decode(file_get_contents("php://input"));
    
    if(isset($data->nama) && isset($data->skor)) {
        // Membersihkan input untuk mencegah SQL Injection
        $nama = $conn->real_escape_string(strip_tags($data->nama));
        $skor = (int)$data->skor;
        
        if(!empty($nama) && $skor > 0) {
            $sql = "INSERT INTO leaderboard (nama, skor) VALUES ('$nama', $skor)";
            if($conn->query($sql) === TRUE) {
                echo json_encode(["success" => true, "message" => "Skor berhasil disimpan!"]);
            } else {
                echo json_encode(["error" => "Gagal menyimpan data."]);
            }
        } else {
            echo json_encode(["error" => "Nama tidak boleh kosong atau skor tidak valid."]);
        }
    } else {
        echo json_encode(["error" => "Data tidak lengkap."]);
    }
}

$conn->close();
?>