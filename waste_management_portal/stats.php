<?php
require_once "config.php";

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode(get_public_stats($pdo));
