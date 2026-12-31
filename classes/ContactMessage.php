<?php
require_once __DIR__ . '/Database.php';

/**
 * ContactMessage — aloqa murojaatlari bilan ishlash (OOP).
 * Murojaatni tekshiradi, bazaga saqlaydi va admin uchun ro'yxatni qaytaradi.
 */
class ContactMessage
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

    /** Server tomonida validatsiya */
    public function validate(array $data): bool
    {
        $this->errors = [];

        $name = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $subject = trim($data['subject'] ?? '');
        $message = trim($data['message'] ?? '');

        if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $this->errors[] = 'Ism 2–100 belgidan iborat bo\'lishi kerak.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $this->errors[] = 'Email manzili noto\'g\'ri.';
        }

        if ($subject === '' || mb_strlen($subject) < 3 || mb_strlen($subject) > 200) {
            $this->errors[] = 'Mavzu 3–200 belgidan iborat bo\'lishi kerak.';
        }

        if ($message === '' || mb_strlen($message) < 5 || mb_strlen($message) > 2000) {
            $this->errors[] = 'Xabar 5–2000 belgidan iborat bo\'lishi kerak.';
        }

        return empty($this->errors);
    }

    /** Murojaatni bazaga saqlash */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contact_messages (full_name, email, subject, message, ip_address)
             VALUES (:full_name, :email, :subject, :message, :ip_address)'
        );

        return $stmt->execute([
            ':full_name' => trim($data['full_name']),
            ':email' => trim($data['email']),
            ':subject' => trim($data['subject']),
            ':message' => trim($data['message']),
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }

    /** Admin uchun barcha murojaatlar */
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM contact_messages ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    /** Bitta murojaatni o'qilgan deb belgilash */
    public function markAsRead(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** Murojaatni o'chirish */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contact_messages WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
