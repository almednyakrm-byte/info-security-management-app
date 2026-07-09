<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array('/' => 'getAll', '/:id' => 'getById'),
    'POST' => array('/' => 'create'),
    'PUT' => array('/' => 'update'),
    'DELETE' => array('/:id' => 'delete')
);

// Get route and method
$method = $_SERVER['REQUEST_METHOD'];
$route = $_SERVER['REQUEST_URI'];

// Check if route exists
if (!isset($routes[$method][$route])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Get route handler
$handler = $routes[$method][$route];

// Call route handler
$result = call_user_func(array($this, $handler), $input);

// Output result
http_response_code($result['status']);
header('Content-Type: application/json');
echo json_encode($result['data']);

// Route handlers
function getAll() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM أمن_المعلومات');
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array('status' => 200, 'data' => $data);
}

function getById($input) {
    global $pdo;
    $id = $input['id'];
    $stmt = $pdo->prepare('SELECT * FROM أمن_المعلومات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$data) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
        exit;
    }
    return array('status' => 200, 'data' => $data);
}

function create($input) {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid Request'));
        exit;
    }
    // Sanitize input
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);
    // Insert data
    $stmt = $pdo->prepare('INSERT INTO أمن_المعلومات (name, description) VALUES (' . $name . ', ' . $description . ')');
    $stmt->execute();
    $id = $pdo->lastInsertId();
    return array('status' => 201, 'data' => array('id' => $id));
}

function update($input) {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid Request'));
        exit;
    }
    // Sanitize input
    $id = $input['id'];
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);
    // Update data
    $stmt = $pdo->prepare('UPDATE أمن_المعلومات SET name = ' . $name . ', description = ' . $description . ' WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return array('status' => 200, 'data' => array('message' => 'Updated successfully'));
}

function delete($input) {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid Request'));
        exit;
    }
    // Sanitize input
    $id = $input['id'];
    // Delete data
    $stmt = $pdo->prepare('DELETE FROM أمن_المعلومات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return array('status' => 200, 'data' => array('message' => 'Deleted successfully'));
}