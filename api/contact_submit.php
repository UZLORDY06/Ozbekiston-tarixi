<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Faqat POST so\'rov ruxsat etiladi.']], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../classes/ContactMessage.php';

// JSON yoki oddiy form ma'lumotlarini qabul qilish
$input = $_POST;
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
}

try {
    $contact = new ContactMessage();

    if (!$contact->validate($input)) {
        http_response_code(422);
        echo json_encode([
            'ok' => false,
            'errors' => $contact->getErrors(),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $contact->create($input);

    echo json_encode([
        'ok' => true,
        'message' => 'Xabaringiz muvaffaqiyatli yuborildi. Tez orada javob beramiz.',
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errors' => ['Server xatoligi yuz berdi. Iltimos, keyinroq urinib ko\'ring.'],
    ], JSON_UNESCAPED_UNICODE);
}
