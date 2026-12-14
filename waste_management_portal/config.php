<?php
// Update these settings to match your local MySQL installation.
$host = "localhost";
$dbname = "waste_management";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database connection failed. Check config.php and import database.sql in phpMyAdmin.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

function is_admin() {
    return !empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash() {
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function get_public_stats(PDO $pdo) {
    $stmt = $pdo->query(
        "SELECT
            COUNT(*) AS total,
            COUNT(CASE WHEN status='Pending' THEN 1 END) AS pending,
            COUNT(CASE WHEN status='In Progress' THEN 1 END) AS in_progress,
            COUNT(CASE WHEN status='Completed' THEN 1 END) AS completed
         FROM complaints"
    );
    $stats = $stmt->fetch();

    return [
        'total' => (int)$stats['total'],
        'pending' => (int)$stats['pending'],
        'inProgress' => (int)$stats['in_progress'],
        'completed' => (int)$stats['completed'],
    ];
}
?>