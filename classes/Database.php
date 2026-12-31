<?php
/**
 * Database — PDO orqali MySQL ulanishini boshqaruvchi OOP klass.
 * Bitta ulanish (singleton) ishlatiladi.
 */
class Database
{
    private static ?PDO $instance = null;
    private PDO $pdo;

    private function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new PDO($dsn, $config['username'], $config['password'], $options);
    }

    /** Singleton ulanishni qaytaradi */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../config/database.php';
            $db = new self($config);
            self::$instance = $db->pdo;
        }

        return self::$instance;
    }
}
