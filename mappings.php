<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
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
$mappingId = null;

// For DELETE requests, get ID from request body
if ($method === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $mappingId = isset($input['id']) ? (int)$input['id'] : null;
}

// For PUT requests, get ID from query parameter or request body
if ($method === 'PUT') {
    $mappingId = isset($_GET['id']) ? (int)$_GET['id'] : null;
    if (!$mappingId) {
        $input = json_decode(file_get_contents('php://input'), true);
        $mappingId = isset($input['id']) ? (int)$input['id'] : null;
    }
}

try {
    switch ($method) {
        case 'GET':
            if ($mappingId) {
                getMappingById($pdo, $mappingId);
            } else {
                getAllMappings($pdo);
            }
            break;
        case 'POST':
            createMapping($pdo);
            break;
        case 'PUT':
            if ($mappingId) {
                updateMapping($pdo, $mappingId);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Mapping ID required for update']);
            }
            break;
        case 'DELETE':
            if ($mappingId) {
                deleteMapping($pdo, $mappingId);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Mapping ID required for deletion']);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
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
            mappings JSON NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_name (name),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        // Table might already exist
    }
}

function getAllMappings($pdo) {
    $stmt = $pdo->prepare("SELECT id, name, mappings, created_at FROM mapping_configurations ORDER BY created_at DESC");
    $stmt->execute();
    
    $mappings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($mappings as &$mapping) {
        if (is_string($mapping['mappings'])) {
            $mapping['mappings'] = json_decode($mapping['mappings'], true);
        }
    }
    
    echo json_encode($mappings);
}

function getMappingById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT id, name, mappings, created_at FROM mapping_configurations WHERE id = ?");
    $stmt->execute([$id]);
    
    $mapping = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$mapping) {
        http_response_code(404);
        echo json_encode(['error' => 'Mapping not found']);
        return;
    }
    
    if (is_string($mapping['mappings'])) {
        $mapping['mappings'] = json_decode($mapping['mappings'], true);
    }
    
    echo json_encode($mapping);
}

function createMapping($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['name']) || !isset($input['mappings'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and mappings are required']);
        return;
    }
    
    $name = trim($input['name']);
    $mappings = $input['mappings'];
    
    if (empty($name) || !is_array($mappings)) {
        http_response_code(400);
        echo json_encode(['error' => 'Valid name and mappings array are required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO mapping_configurations (name, mappings) VALUES (?, ?)");
        $stmt->execute([$name, json_encode($mappings)]);
        
        $id = $pdo->lastInsertId();
        
        http_response_code(201);
        echo json_encode([
            'id' => $id,
            'name' => $name,
            'mappings' => $mappings,
            'message' => 'Mapping saved successfully'
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            http_response_code(409);
            echo json_encode(['error' => 'Mapping name already exists']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to save mapping: ' . $e->getMessage()]);
        }
    }
}

function updateMapping($pdo, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['name']) || !isset($input['mappings'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and mappings are required']);
        return;
    }
    
    $name = trim($input['name']);
    $mappings = $input['mappings'];
    
    if (empty($name) || !is_array($mappings)) {
        http_response_code(400);
        echo json_encode(['error' => 'Valid name and mappings array are required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE mapping_configurations SET name = ?, mappings = ? WHERE id = ?");
        $stmt->execute([$name, json_encode($mappings), $id]);
        
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Mapping not found']);
            return;
        }
        
        echo json_encode([
            'id' => $id,
            'name' => $name,
            'mappings' => $mappings,
            'message' => 'Mapping updated successfully'
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            http_response_code(409);
            echo json_encode(['error' => 'Mapping name already exists']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update mapping: ' . $e->getMessage()]);
        }
    }
}

function deleteMapping($pdo, $id = null) {
    if (!$id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
    }
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Mapping ID required for deletion']);
        return;
    }
    
    $stmt = $pdo->prepare("DELETE FROM mapping_configurations WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Mapping not found']);
        return;
    }
    
    echo json_encode(['message' => 'Mapping deleted successfully']);
}
?>