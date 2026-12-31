<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Faqat GET so\'rov ruxsat etiladi.']], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../classes/Quiz.php';

try {
    $quiz = new Quiz();
    $questions = $quiz->getQuestionsForClient();

    echo json_encode([
        'ok' => true,
        'questions' => $questions,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'errors' => ['Savollarni yuklashda xatolik yuz berdi.'],
        'questions' => [],
    ], JSON_UNESCAPED_UNICODE);
}
