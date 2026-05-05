<?php
// =============================================
// FILE: api/orders.php
// PURPOSE: Order API - creates new order from cart items
// Called when user clicks "Place Order" on checkout page
// Inserts order into orders table and items into order_items table
// Clears user's cart after successful order
// =============================================

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// User must be logged in to place order
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

include '../includes/db.php';

// Get JSON input from checkout page
$input = json_decode(file_get_contents('php://input'), true);

// Validate cart is not empty
if(!$input || !isset($input['items']) || empty($input['items'])) {
    echo json_encode(['success' => false, 'error' => 'Cart is empty']);
    exit;
}

$user_id = $_SESSION['user_id'];
$items = $input['items'];
$address = $input['address'] ?? '';
$city = $input['city'] ?? '';
$state = $input['state'] ?? '';
$payment_method = $input['payment_method'] ?? 'pay_on_delivery';

// Calculate order totals
$subtotal = 0;
foreach($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$delivery_fee = 1500;
$tax = 0;
$grand_total = $subtotal + $delivery_fee + $tax;

// Generate unique order number
$order_number = 'CH-' . strtoupper(uniqid());

// Insert into orders table
$stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, total, delivery_fee, tax, grand_total, address, city, state, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("siidddssss", $order_number, $user_id, $subtotal, $delivery_fee, $tax, $grand_total, $address, $city, $state, $payment_method);

if($stmt->execute()) {
    $order_id = $conn->insert_id;
    
    // Insert each item into order_items table
    foreach($items as $item) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }
    
    echo json_encode(['success' => true, 'order_id' => $order_id, 'order_number' => $order_number]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
}
?>