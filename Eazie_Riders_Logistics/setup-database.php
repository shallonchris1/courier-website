<?php
require_once __DIR__ . '/database.php';

try {
    database_initialize();
    $pdo = database_connection();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    header('Content-Type: text/plain; charset=utf-8');
    echo "MySQL setup complete.\n";
    echo 'Database: ' . database_config()['database'] . "\n";
    echo 'Tables: ' . implode(', ', $tables) . "\n";
} catch (Throwable $error) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'MySQL setup failed: ' . $error->getMessage();
}
