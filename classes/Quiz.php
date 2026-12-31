<?php
require_once __DIR__ . '/Database.php';

/**
 * Quiz — test savollari va natijalar bilan ishlash (OOP).
 * Savollarni bazadan oladi, javoblarni serverda tekshiradi, natijani saqlaydi.
 */
class Quiz
{
    private PDO $db;
    private array $errors = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    /** Frontend uchun faol savollarni variantlari bilan olish (to'g'ri javob ko'rsatilmaydi) */
    public function getQuestionsForClient(): array
    {
        $questionsStmt = $this->db->query(
            'SELECT id, question_text, explanation, sort_order
             FROM quiz_questions
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC'
        );
        $questions = $questionsStmt->fetchAll();

        $optionsStmt = $this->db->prepare(
            'SELECT id, option_text, sort_order
             FROM quiz_options
             WHERE question_id = :question_id
             ORDER BY sort_order ASC, id ASC'
        );

        $result = [];
        foreach ($questions as $q) {
            $optionsStmt->execute([':question_id' => $q['id']]);
            $options = $optionsStmt->fetchAll();
            $result[] = [
                'id' => (int) $q['id'],
                'question' => $q['question_text'],
                'explanation' => $q['explanation'],
                'options' => array_map(function ($opt) {
                    return [
                        'id' => (int) $opt['id'],
                        'text' => $opt['option_text'],
                    ];
                }, $options),
            ];
        }

        return $result;
    }

    /**
     * Javoblarni serverda tekshirish va natijani saqlash.
     * $answers formati: [question_id => option_id, ...]
     */
    public function submitResult(string $fullName, array $answers): array
    {
        $this->errors = [];
        $fullName = trim($fullName);

        if ($fullName === '' || mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
            $this->errors[] = 'Ism 2–100 belgidan iborat bo\'lishi kerak.';
            return ['ok' => false, 'errors' => $this->errors];
        }

        $questions = $this->getQuestionsForClient();
        if (empty($questions)) {
            $this->errors[] = 'Test savollari topilmadi.';
            return ['ok' => false, 'errors' => $this->errors];
        }

        $total = count($questions);
        $score = 0;
        $details = [];

        // To'g'ri javoblarni bazadan olamiz
        $correctStmt = $this->db->prepare(
            'SELECT id FROM quiz_options WHERE question_id = :qid AND is_correct = 1 LIMIT 1'
        );

        foreach ($questions as $q) {
            $qid = $q['id'];
            $selected = isset($answers[$qid]) ? (int) $answers[$qid] : 0;

            $correctStmt->execute([':qid' => $qid]);
            $correctRow = $correctStmt->fetch();
            $correctOptionId = $correctRow ? (int) $correctRow['id'] : 0;

            $isCorrect = ($selected > 0 && $selected === $correctOptionId);
            if ($isCorrect) {
                $score++;
            }

            $details[] = [
                'question_id' => $qid,
                'selected_option_id' => $selected,
                'correct_option_id' => $correctOptionId,
                'is_correct' => $isCorrect,
            ];
        }

        $percent = ($total > 0) ? round(($score / $total) * 100, 2) : 0;

        $insert = $this->db->prepare(
            'INSERT INTO quiz_results (full_name, score, total_questions, percent, answers_json, ip_address)
             VALUES (:full_name, :score, :total_questions, :percent, :answers_json, :ip_address)'
        );
        $insert->execute([
            ':full_name' => $fullName,
            ':score' => $score,
            ':total_questions' => $total,
            ':percent' => $percent,
            ':answers_json' => json_encode($details, JSON_UNESCAPED_UNICODE),
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        return [
            'ok' => true,
            'result_id' => (int) $this->db->lastInsertId(),
            'score' => $score,
            'total' => $total,
            'percent' => $percent,
            'details' => $details,
        ];
    }

    /** Admin: barcha natijalar tarixi */
    public function getResults(): array
    {
        $stmt = $this->db->query('SELECT * FROM quiz_results ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    /** Admin: savollar ro'yxati (boshqaruv uchun) */
    public function getAllQuestionsAdmin(): array
    {
        $stmt = $this->db->query('SELECT * FROM quiz_questions ORDER BY sort_order ASC, id ASC');
        return $stmt->fetchAll();
    }

    public function getQuestionById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM quiz_questions WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getOptionsByQuestion(int $questionId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM quiz_options WHERE question_id = :qid ORDER BY sort_order ASC, id ASC');
        $stmt->execute([':qid' => $questionId]);
        return $stmt->fetchAll();
    }

    /** Admin: savol yaratish (variantlar bilan) */
    public function createQuestion(array $data): bool
    {
        $question = trim($data['question_text'] ?? '');
        $explanation = trim($data['explanation'] ?? '');
        $sort = (int) ($data['sort_order'] ?? 0);
        $options = $data['options'] ?? [];
        $correctIndex = (int) ($data['correct_index'] ?? -1);

        $cleanOptions = [];
        foreach ($options as $i => $text) {
            $text = trim((string) $text);
            if ($text === '') continue;
            $cleanOptions[] = ['text' => $text, 'correct' => ($i === $correctIndex), 'sort' => $i + 1];
        }
        if ($question === '' || $explanation === '' || count($cleanOptions) < 2) {
            $this->errors[] = 'Savol, izoh va kamida 2 ta variant kiriting.';
            return false;
        }
        $hasCorrect = false;
        foreach ($cleanOptions as $o) { if ($o['correct']) { $hasCorrect = true; break; } }
        if (!$hasCorrect) {
            $this->errors[] = "To'g'ri javobni belgilang (bo'sh variantni emas).";
            return false;
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO quiz_questions (question_text, explanation, sort_order, is_active)
                 VALUES (:q, :e, :s, 1)'
            );
            $stmt->execute([':q' => $question, ':e' => $explanation, ':s' => $sort]);
            $questionId = (int) $this->db->lastInsertId();

            $optStmt = $this->db->prepare(
                'INSERT INTO quiz_options (question_id, option_text, is_correct, sort_order)
                 VALUES (:qid, :text, :correct, :sort)'
            );

            foreach ($cleanOptions as $i => $opt) {
                $optStmt->execute([
                    ':qid' => $questionId,
                    ':text' => $opt['text'],
                    ':correct' => $opt['correct'] ? 1 : 0,
                    ':sort' => $i + 1,
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            $this->errors[] = 'Saqlashda xatolik: ' . $e->getMessage();
            return false;
        }
    }

    /** Admin: savolni yangilash (variantlar qayta yoziladi) */
    public function updateQuestion(int $id, array $data): bool
    {
        $question = trim($data['question_text'] ?? '');
        $explanation = trim($data['explanation'] ?? '');
        $sort = (int) ($data['sort_order'] ?? 0);
        $options = $data['options'] ?? [];
        $correctIndex = (int) ($data['correct_index'] ?? -1);

        $cleanOptions = [];
        foreach ($options as $i => $text) {
            $text = trim((string) $text);
            if ($text === '') continue;
            $cleanOptions[] = ['text' => $text, 'correct' => ($i === $correctIndex), 'sort' => $i + 1];
        }
        if ($question === '' || $explanation === '' || count($cleanOptions) < 2) {
            $this->errors[] = 'Savol, izoh va kamida 2 ta variant kiriting.';
            return false;
        }
        $hasCorrect = false;
        foreach ($cleanOptions as $o) { if ($o['correct']) { $hasCorrect = true; break; } }
        if (!$hasCorrect) {
            $this->errors[] = "To'g'ri javobni belgilang (bo'sh variantni emas).";
            return false;
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'UPDATE quiz_questions SET question_text = :q, explanation = :e, sort_order = :s WHERE id = :id'
            );
            $stmt->execute([':q' => $question, ':e' => $explanation, ':s' => $sort, ':id' => $id]);

            $del = $this->db->prepare('DELETE FROM quiz_options WHERE question_id = :qid');
            $del->execute([':qid' => $id]);

            $optStmt = $this->db->prepare(
                'INSERT INTO quiz_options (question_id, option_text, is_correct, sort_order)
                 VALUES (:qid, :text, :correct, :sort)'
            );
            foreach ($cleanOptions as $i => $opt) {
                $optStmt->execute([
                    ':qid' => $id,
                    ':text' => $opt['text'],
                    ':correct' => $opt['correct'] ? 1 : 0,
                    ':sort' => $i + 1,
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            $this->errors[] = 'Yangilashda xatolik: ' . $e->getMessage();
            return false;
        }
    }

    /** Admin: savolni o'chirish */
    public function deleteQuestion(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM quiz_questions WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
