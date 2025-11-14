<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($name && $email && $message) {
        $stmt = $conn->prepare("INSERT INTO contact_inquiries (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Inquiry submitted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to submit inquiry']);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
$conn->close();
?>