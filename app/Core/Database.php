<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Database Class
 * Manages the PDO MySQL database connection using the Singleton Pattern.
 * Designed to be clean, easy for beginner PHP students to understand, and safe against SQL Injection.
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Get active PDO database instance
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';

            try {
                // Supports both unix socket and standard TCP host/port
                if (!empty($config['socket']) && file_exists($config['socket'])) {
                    $dsn = sprintf(
                        "mysql:unix_socket=%s;dbname=%s;charset=%s",
                        $config['socket'],
                        $config['database'],
                        $config['charset']
                    );
                } else {
                    $dsn = sprintf(
                        "mysql:host=%s;port=%s;dbname=%s;charset=%s",
                        $config['host'],
                        $config['port'],
                        $config['database'],
                        $config['charset']
                    );
                }

                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                self::$instance = new PDO($dsn, $config['username'], $config['password'], $options);
            } catch (PDOException $e) {
                http_response_code(500);
                $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
                if (str_starts_with($path, '/api/')) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
                    exit;
                }
                die('Database Connection Error: ' . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$instance;
    }
}
