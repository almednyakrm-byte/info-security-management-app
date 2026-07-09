<?php
// Start the session to handle user authentication
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    echo json_encode($user_data);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to check the username and password
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();

        // Check if the user exists and the password is correct
        if ($user_data && password_verify($password, $user_data['password'])) {
            // If the password is correct, set the user's session data
            $_SESSION['user_id'] = $user_data['id'];
            echo json_encode(array('success' => true, 'message' => 'Login successful'));
        } else {
            // If the password is incorrect, return an error message
            echo json_encode(array('success' => false, 'message' => 'Invalid username or password'));
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(array('success' => false, 'message' => 'Missing username or password'));
    }
} elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            // If the username or email is already taken, return an error message
            echo json_encode(array('success' => false, 'message' => 'Username or email already taken'));
            exit;
        }

        // Hash the password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL query to insert the new user
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        $stmt->execute();

        // If the user is created successfully, return a success message
        echo json_encode(array('success' => true, 'message' => 'User created successfully'));
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(array('success' => false, 'message' => 'Missing username, email, or password'));
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the user's session data
    session_destroy();
    echo json_encode(array('success' => true, 'message' => 'Logged out successfully'));
}

// Handle the session status check
if (isset($_GET['action']) && $_GET['action'] == 'status') {
    // Return a JSON response with the user's session status
    echo json_encode(array('logged_in' => isset($_SESSION['user_id'])));
}
?>