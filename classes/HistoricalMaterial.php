<?php
require_once __DIR__ . '/Database.php';

/**
 * HistoricalMaterial — tarixiy materiallar bilan ishlash (OOP, admin CRUD).
 */
class HistoricalMaterial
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

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM historical_materials ORDER BY sort_order ASC, id ASC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM historical_materials WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function validate(array $data): bool
    {
        $this->errors = [];
        $title = trim($data['title'] ?? '');
        $period = trim($data['period'] ?? '');
        $summary = trim($data['summary'] ?? '');
        $content = trim($data['content'] ?? '');

        if ($title === '' || mb_strlen($title) > 200) {
            $this->errors[] = 'Sarlavha 1–200 belgidan iborat bo\'lishi kerak.';
        }
        if ($period === '' || mb_strlen($period) > 100) {
            $this->errors[] = 'Davr 1–100 belgidan iborat bo\'lishi kerak.';
        }
        if ($summary === '' || mb_strlen($summary) > 500) {
            $this->errors[] = 'Qisqa tavsif 1–500 belgidan iborat bo\'lishi kerak.';
        }
        if ($content === '') {
            $this->errors[] = 'Matn bo\'sh bo\'lmasligi kerak.';
        }
        return empty($this->errors);
    }

    public function create(array $data): bool
    {
        if (!$this->validate($data)) return false;

        $stmt = $this->db->prepare(
            'INSERT INTO historical_materials (title, period, summary, content, image_url, sort_order)
             VALUES (:title, :period, :summary, :content, :image_url, :sort_order)'
        );

        return $stmt->execute([
            ':title' => trim($data['title']),
            ':period' => trim($data['period']),
            ':summary' => trim($data['summary']),
            ':content' => trim($data['content']),
            ':image_url' => trim($data['image_url'] ?? '') ?: null,
            ':sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);
    }

    public function update(int $id, array $data): bool
    {
        if (!$this->validate($data)) return false;

        $stmt = $this->db->prepare(
            'UPDATE historical_materials
             SET title = :title, period = :period, summary = :summary, content = :content,
                 image_url = :image_url, sort_order = :sort_order
             WHERE id = :id'
        );

        return $stmt->execute([
            ':title' => trim($data['title']),
            ':period' => trim($data['period']),
            ':summary' => trim($data['summary']),
            ':content' => trim($data['content']),
            ':image_url' => trim($data['image_url'] ?? '') ?: null,
            ':sort_order' => (int) ($data['sort_order'] ?? 0),
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM historical_materials WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
