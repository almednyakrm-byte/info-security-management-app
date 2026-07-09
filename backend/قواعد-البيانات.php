<?php
require_once 'db.php';

// Get user role and logged-in status from session
$userRole = $_SESSION['userRole'];
$loggedIn = $_SESSION['loggedIn'];

// Get input data from JSON payload or POST request
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate and sanitize input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Prepare database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all records
if (isset($inputData['action']) && $inputData['action'] == 'get_all') {
    if (!$loggedIn) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $stmt = $db->prepare('SELECT * FROM قواعد_البيانات');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
    exit;
}

// GET single record
if (isset($inputData['action']) && $inputData['action'] == 'get_one') {
    if (!$loggedIn) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $id = (int) $inputData['id'];
    $stmt = $db->prepare('SELECT * FROM قواعد_البيانات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$record) {
        http_response_code(404);
        echo json_encode(['error' => 'Record not found']);
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($record);
    exit;
}

// POST new record
if (isset($inputData['action']) && $inputData['action'] == 'create') {
    if (!$loggedIn || $userRole != 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $name = trim($inputData['name']);
    $description = trim($inputData['description']);
    
    if (empty($name) || empty($description)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }
    
    $stmt = $db->prepare('INSERT INTO قواعد_البيانات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Record created successfully']);
    exit;
}

// PUT update record
if (isset($inputData['action']) && $inputData['action'] == 'update') {
    if (!$loggedIn || $userRole != 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $id = (int) $inputData['id'];
    $name = trim($inputData['name']);
    $description = trim($inputData['description']);
    
    if (empty($name) || empty($description)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }
    
    $stmt = $db->prepare('UPDATE قواعد_البيانات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Record updated successfully']);
    exit;
}

// DELETE record
if (isset($inputData['action']) && $inputData['action'] == 'delete') {
    if (!$loggedIn || $userRole != 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $id = (int) $inputData['id'];
    
    $stmt = $db->prepare('DELETE FROM قواعد_البيانات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Record deleted successfully']);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Invalid request']);
exit;