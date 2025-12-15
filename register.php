<?php
include 'config.php';

header("Content-Type: application/json");

// Ambil data JSON dari fetch()
$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Cek apakah email sudah terdaftar
$check = $conn->prepare("SELECT * FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email sudah digunakan."]);
    exit;
}

// Simpan ke database
$stmt = $conn->prepare("INSERT INTO users (id,username, email, password) VALUES (NULL,?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);


if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menyimpan data."]);
}

?>
