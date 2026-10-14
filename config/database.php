<?php
// config/database.php
// PDO Database Configuration - Clean and beginner-friendly for HTML/PHP students

return [
    'host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'port'     => getenv('DB_PORT') ?: (file_exists('/tmp/mysql_data/mysql.sock') ? '3307' : '3306'),
    'database' => getenv('DB_NAME') ?: 'tuku_pos',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'charset'  => 'utf8mb4',
    'socket'   => file_exists('/tmp/mysql_data/mysql.sock') ? '/tmp/mysql_data/mysql.sock' : null,
];
