<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING);

    // Sample services for search (in production, store in database)
    $services = [
        ['name' => 'Ayurvedic Therapy', 'description' => 'Traditional healing with personalized treatments.'],
        ['name' => 'Yoga & Meditation', 'description' => 'Enhance mindfulness and physical well-being.'],
        ['name' => 'Nutrition Consultation', 'description' => 'Tailored diet plans for health goals.'],
        ['name' => 'Physiotherapy', 'description' => 'Recover and strengthen with expert sessions.'],
        ['name' => 'Massage Therapy', 'description' => 'Relax and rejuvenate with therapeutic massages.'],
        ['name' => 'Wellness Programs', 'description' => 'Holistic programs for a balanced lifestyle.']
    ];

    $results = array_filter($services, function($service) use ($query) {
        return stripos($service['name'], $query) !== false || stripos($service['description'], $query) !== false;
    });

    echo json_encode(['status' => 'success', 'results' => array_values($results)]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
$conn->close();
?>