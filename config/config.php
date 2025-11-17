<?php
// Global configuration for database and Gemini API access.

define('DB_HOST', 'localhost');
define('DB_NAME', 'sity_support');
define('DB_USER', 'root');
define('DB_PASS', '');

define('GEMINI_API_KEY', 'AIzaSyB5N2kmuhf1gVPnSvcKOgW8FIpE_ZTUyaU');
define('GEMINI_MODEL', 'gemini-1.5-flash');

function get_db_connection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed', 'details' => $e->getMessage()]);
        exit;
    }

    return $pdo;
}
