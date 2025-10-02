<?php
declare(strict_types=1);

namespace Modular\Helpers;

use PDO;
use PDOException;

/**
 * Class Database
 *
 * Singleton for managing a PDO database connection using environment configuration.
 */
class DatabaseHelpers
{
    /**
     * The singleton instance of the Database.
     *
     * @var Database|null
     */
    private static $instance = null;

    /**
     * The PDO connection instance.
     *
     * @var PDO
     */
    private $pdo;

    /**
     * Database constructor.
     *
     * Initializes the PDO connection using environment variables.
     *
     * @throws \Exception If the connection fails.
     */
    private function __construct()
    {
        $dbHost   = $_ENV['DB_HOST']   ?? null;
        $dbName   = $_ENV['DB_DATABASE'] ?? null;
        $dbUser   = $_ENV['DB_USERNAME'] ?? null;
        $dbPass   = $_ENV['DB_PASSWORD'] ?? null;
        $dbCharset = $_ENV['DB_CHARSET']  ?? 'utf8mb4';
        $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset;port=3306";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            $this->pdo = new PDO($dsn, $dbUser, $dbPass, $options);
        } catch (PDOException $e) {
            throw new \Exception('Database connection failed: ' . $e->getMessage());
        }
    }

    /**
     * Returns the singleton instance of the Database.
     *
     * @return Database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Returns the PDO connection instance.
     *
     * @return PDO
     */
    public function getConnection()
    {
        return $this->pdo;
    }
}
