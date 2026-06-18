<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");

$file = 'messages.json';

// Inisialisasi file JSON jika belum ada
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Menerima kiriman dari form kontak
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['name']) || empty($input['email']) || empty($input['message'])) {
        echo json_encode(["success" => false, "message" => "Semua field wajib diisi."]);
        exit;
    }

    $currentData = json_decode(file_get_contents($file), true);
    
    // Siapkan struktur pesan baru
    $newMessage = [
        "id" => time() . '-' . rand(1000, 9999),
        "name" => htmlspecialchars($input['name']),
        "email" => filter_var($input['email'], FILTER_SANITIZE_EMAIL),
        "subject" => !empty($input['subject']) ? htmlspecialchars($input['subject']) : 'No Subject',
        "message" => htmlspecialchars($input['message']),
        "date" => date('Y-m-d H:i:s')
    ];

    // Taruh pesan terbaru di urutan paling atas
    array_unshift($currentData, $newMessage);
    
    if (file_put_contents($file, json_encode($currentData, JSON_PRETTY_PRINT))) {
        echo json_encode(["success" => true, "message" => "Pesan Anda berhasil dikirim!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal menyimpan pesan ke sistem."]);
    }
} 
elseif ($method === 'GET') {
    // Mengambil semua pesan untuk admin.html
    $currentData = json_decode(file_get_contents($file), true);
    echo json_encode(["success" => true, "data" => $currentData]);
}
?>