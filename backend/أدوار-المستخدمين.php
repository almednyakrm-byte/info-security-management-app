<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $id = intval($input['id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch result
        $result = $stmt->fetch();

        // Output result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'list') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين');
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'list_by_user') {
    // Validate input
    if (!isset($input['user_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $user_id = intval($input['user_id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'count') {
    // Validate input
    if (!isset($input['user_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $user_id = intval($input['user_id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM أدوار_المستخدمين WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        // Fetch result
        $result = $stmt->fetch();

        // Output result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين');
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all_by_user') {
    // Validate input
    if (!isset($input['user_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $user_id = intval($input['user_id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all_by_role') {
    // Validate input
    if (!isset($input['role_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $role_id = intval($input['role_id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE role_id = :role_id');
        $stmt->bindParam(':role_id', $role_id);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all_by_status') {
    // Validate input
    if (!isset($input['status'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $status = $input['status'];

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE status = :status');
        $stmt->bindParam(':status', $status);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all_by_date') {
    // Validate input
    if (!isset($input['date'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $date = $input['date'];

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE date = :date');
        $stmt->bindParam(':date', $date);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($results);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_all_by_user_and_role') {
    // Validate input
    if (!isset($input['user_id']) || !isset($input['role_id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $user_id = intval($input['user_id']);
    $role_id = intval($input['role_id']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM أدوار_المستخدمين WHERE user_id = :user_id AND role_id = :role_id');
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':role_id', $role_id);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll();

        // Output results
        http_response_code