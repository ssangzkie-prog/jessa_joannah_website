<?php
// place_order.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Include database configuration
require_once 'config.php';

// Start session to check if user is logged in
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Log the received data for debugging
    error_log("Received order data: " . print_r($input, true));
    
    if (!$input) {
        echo json_encode(['success' => false, 'message' => 'No data received']);
        exit;
    }
    
    // Validate required fields
    $required = ['full_name', 'email', 'phone', 'address', 'city', 'province', 'zip', 'total', 'items'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
            exit;
        }
    }
    
    // Use the placeOrder function from config.php
    $result = placeOrder($input);
    
    if ($result['success']) {
        echo json_encode([
            'success' => true, 
            'order_id' => $result['order_id'],
            'message' => 'Order placed successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => $result['message']
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid request method'
    ]);
}
?>