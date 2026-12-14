<?php
require_once "config.php";
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed.");
}

$stmt = $pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=? AND COALESCE(is_read,0)=0");
$stmt->execute([$_SESSION['user']['id']]);

header("Location: dashboard.php");
exit;
