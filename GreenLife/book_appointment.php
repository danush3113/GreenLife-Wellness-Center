<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = $_SESSION['user_id'];
    $therapist_id = filter_input(INPUT_POST, 'therapist_id', FILTER_SANITIZE_NUMBER_INT);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_STRING);
    $appointment_date = filter_input(INPUT_POST, 'appointment_date', FILTER_SANITIZE_STRING);

    if ($therapist_id && $service && $appointment_date) {
        $stmt = $conn->prepare("INSERT INTO appointments (client_id, therapist_id, service, appointment_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $client_id, $therapist_id, $service, $appointment_date);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Appointment booked successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to book appointment']);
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