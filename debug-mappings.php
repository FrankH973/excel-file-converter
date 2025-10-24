<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // CORS preflight
}

require_once 'config.php';

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

initializeDatabase($pdo);

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            getAllMappings($pdo);
            break;
        case 'POST':
            createMapping($pdo);
            break;
        case 'PUT':
            updateMapping($pdo);
            break;
        case 'DELETE':
            deleteMapping($pdo);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed: ' . $method]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

function initializeDatabase($pdo) {
    $sql = "
        CREATE TABLE IF NOT EXISTS mapping_configurations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL UNIQUE,
            mappings TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    $pdo->exec($sql);
}

function getAllMappings($pdo) {
    $stmt = $pdo->prepare("SELECT id, name, mappings, created_at FROM mapping_configurations ORDER BY created_at DESC");
    $stmt->execute();
    $mappings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($mappings as &$mapping) {
        $mapping['mappings'] = json_decode($mapping['mappings'], true);
    }

    echo json_encode($mappings);
}

function createMapping($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['name'], $input['mappings'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and mappings are required']);
        return;
    }

    $stmt = $pdo->prepare("INSERT INTO mapping_configurations (name, mappings) VALUES (?, ?)");
    $stmt->execute([$input['name'], json_encode($input['mappings'])]);

    echo json_encode(['message' => 'Mapping saved successfully', 'id' => $pdo->lastInsertId()]);
}

function updateMapping($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id'], $input['name'], $input['mappings'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID, name and mappings are required']);
        return;
    }

    $stmt = $pdo->prepare("UPDATE mapping_configurations SET name = ?, mappings = ? WHERE id = ?");
    $stmt->execute([$input['name'], json_encode($input['mappings']), $input['id']]);

    echo json_encode(['message' => 'Mapping updated successfully']);
}

function deleteMapping($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required for deletion']);
        return;
    }

    $stmt = $pdo->prepare("DELETE FROM mapping_configurations WHERE id = ?");
    $stmt->execute([$input['id']]);

    echo json_encode(['message' => 'Mapping deleted successfully']);
}
?>