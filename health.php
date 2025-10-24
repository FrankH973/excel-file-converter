<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';
$dbStatus = 'unknown';
try {
    $pdo = new PDO($dsn, $username, $password, $options);
    $dbStatus = 'connected';
} catch (PDOException $e) {
    $dbStatus = 'failed: ' . $e->getMessage();
}

echo json_encode([
    'status' => 'OK',
    'timestamp' => date('c'),
    'server' => 'PHP/' . phpversion(),
    'database' => $dbStatus
]);
?>