<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Faqat POST so\'rov ruxsat etiladi.']], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../classes/Quiz.php';

$input = $_POST;
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
}

$fullName = trim((string) ($input['full_name'] ?? ''));
$answers = $input['answers'] ?? [];
if (!is_array($answers)) {
    $answers = [];
}

// Javoblarni int ga normallashtirish
$normalized = [];
foreach ($answers as $qid => $oid) {
    $normalized[(int) $qid] = (int) $oid;
}

try {
    $quiz = new Quiz();
    $result = $quiz->submitResult($fullName, $normalized);

    if (!$result['ok']) {
        http_response_code(422);
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errors' => ['Natijani saqlashda xatolik yuz berdi.'],
    ], JSON_UNESCAPED_UNICODE);
}
