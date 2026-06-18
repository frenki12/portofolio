<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak didukung.',
    ]);
    exit;
}

$rawInput = file_get_contents('php://input');
$payload = json_decode($rawInput, true);

if (!is_array($payload)) {
    $payload = $_POST;
}

$name = trim($payload['name'] ?? '');
$email = trim($payload['email'] ?? '');
$subject = trim($payload['subject'] ?? '');
$message = trim($payload['message'] ?? '');
$errors = [];

if ($name === '') {
    $errors['name'] = 'Nama wajib diisi.';
}

if ($email === '') {
    $errors['email'] = 'Email wajib diisi.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email belum valid.';
}

if ($subject === '') {
    $errors['subject'] = 'Topik wajib diisi.';
}

if ($message === '') {
    $errors['message'] = 'Pesan wajib diisi.';
} elseif (strlen($message) < 12) {
    $errors['message'] = 'Pesan terlalu pendek.';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Periksa kembali data yang belum lengkap.',
        'errors' => $errors,
    ]);
    exit;
}

$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage';
$storageFile = $storageDir . DIRECTORY_SEPARATOR . 'messages.json';

if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Folder penyimpanan pesan belum bisa dibuat.',
    ]);
    exit;
}

$messages = [];

if (is_file($storageFile)) {
    $existing = json_decode(file_get_contents($storageFile), true);
    if (is_array($existing)) {
        $messages = $existing;
    }
}

$messages[] = [
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
    'submitted_at' => date('c'),
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
];

$saved = file_put_contents(
    $storageFile,
    json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($saved === false) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Pesan belum bisa disimpan. Silakan coba lagi.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Pesan berhasil dikirim. Terima kasih, kami akan menghubungi Anda kembali.',
]);
