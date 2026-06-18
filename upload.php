<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak didukung.']);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'File belum berhasil diunggah.']);
    exit;
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
$originalName = $_FILES['file']['name'];
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions, true)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Format file harus JPG, PNG, WEBP, atau PDF.',
    ]);
    exit;
}

if ($_FILES['file']['size'] > 5 * 1024 * 1024) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Ukuran file maksimal 5MB.',
    ]);
    exit;
}

$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'uploads';

if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Folder upload belum bisa dibuat.']);
    exit;
}

$safeBaseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($originalName, PATHINFO_FILENAME));
$safeBaseName = trim($safeBaseName, '-') ?: 'file';
$fileName = $safeBaseName . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extension;
$targetPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'File belum bisa disimpan.']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'File berhasil diunggah.',
    'path' => 'storage/uploads/' . $fileName,
]);
