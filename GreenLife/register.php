<?php
// Prevent any output before JSON
ob_start();
require_once 'db_config.php';

// Set JSON header
header('Content-Type: application/json; charset=UTF-8');

// Log errors to file instead of displaying
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    if (!$username || !$email || !$full_name || !$password) {
        throw new Exception('Please fill in all required fields');
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Check password length
    if (strlen($password) < 6) {
        throw new Exception('Password must be at least 6 characters long');
    }

    // Check if username or email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    if (!$stmt) {
        error_log("Query preparation failed: " . $conn->error, 3, 'error.log');
        throw new Exception('Database query preparation failed: ' . $conn->error);
    }
    $stmt->bind_param("ss", $username, $email);
    if (!$stmt->execute()) {
        error_log("Query execution failed: " . $stmt->error, 3, 'error.log');
        throw new Exception('Query execution failed: ' . $stmt->error);
    }
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        throw new Exception('Username or email already exists');
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    if (!$hashed_password) {
        throw new Exception('Password hashing failed');
    }

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, password, role, email, full_name) VALUES (?, ?, 'client', ?, ?)");
    if (!$stmt) {
        error_log("Insert query preparation failed: " . $conn->error, 3, 'error.log');
        throw new Exception('Insert query preparation failed: ' . $conn->error);
    }
    $stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
    } else {
        error_log("Insert execution failed: " . $stmt->error, 3, 'error.log');
        throw new Exception('Registration failed: ' . $stmt->error);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage(), 3, 'error.log');
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
ob_end_flush();
?>