<?php
// Prevent any output before JSON
ob_start();
session_start();
require_once 'db_config.php';

// Set JSON header
header('Content-Type: application/json; charset=UTF-8');

// Suppress error display to avoid breaking JSON
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    if (!$username || !$password) {
        throw new Exception('Please fill in all fields');
    }

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    if (!$stmt) {
        throw new Exception('Database query preparation failed');
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $redirect = '';
            switch ($user['role']) {
                case 'client':
                    $redirect = 'client_dashboard.php';
                    break;
                case 'therapist':
                    $redirect = 'therapist_dashboard.php';
                    break;
                case 'admin':
                    $redirect = 'admin_dashboard.php';
                    break;
                default:
                    throw new Exception('Invalid user role');
            }

            echo json_encode(['status' => 'success', 'message' => 'Login successful', 'redirect' => $redirect]);
        } else {
            throw new Exception('Invalid password');
        }
    } else {
        throw new Exception('User not found');
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
ob_end_flush();
?>