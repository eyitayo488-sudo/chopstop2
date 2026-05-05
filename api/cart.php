<?php
// =============================================
// FILE: api/cart.php
// PURPOSE: Shopping Cart API - handles database cart operations
// Supports GET (fetch cart), POST (add/update quantity), DELETE (remove item)
// Each user has their own cart stored in the 'cart' table
// =============================================

session_start();
header('Content-Type: application/json');

// User must be logged in to use cart
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in', 'cart' => []]);
    exit;
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

// =============================================
// GET - Fetch user's cart
// Returns all items in cart with food details (name, price, image)
// =============================================
if($method === 'GET') {
    $result = $conn->query("SELECT c.*, f.name, f.price, f.image FROM cart c JOIN foods f ON c.food_id = f.id WHERE c.user_id = $user_id");
    $cart = [];
    while($row = $result->fetch_assoc()) {
        $cart[] = [
            'food_id' => $row['food_id'],
            'quantity' => (int)$row['quantity'],
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => $row['image']
        ];
    }
    echo json_encode(['success' => true, 'cart' => $cart]);
    exit;
}

// =============================================
// POST - Add or update cart item
// If item exists, quantity is increased by delta (can be positive or negative)
// If quantity becomes 0 or negative, item is removed
// =============================================
if($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $food_id = (int)$data['food_id'];
    $quantity = (int)$data['quantity'];
    
    // Check if item already exists in cart
    $check = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $user_id AND food_id = $food_id");
    
    if($check && $check->num_rows > 0) {
        // Update existing item
        $item = $check->fetch_assoc();
        $new_qty = $item['quantity'] + $quantity;
        if($new_qty <= 0) {
            $conn->query("DELETE FROM cart WHERE id = " . $item['id']);
        } else {
            $conn->query("UPDATE cart SET quantity = $new_qty WHERE id = " . $item['id']);
        }
    } else {
        // Insert new item
        if($quantity > 0) {
            $stmt = $conn->prepare("INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $food_id, $quantity);
            $stmt->execute();
        }
    }
    
    // Return updated cart after operation
    $result = $conn->query("SELECT c.*, f.name, f.price, f.image FROM cart c JOIN foods f ON c.food_id = f.id WHERE c.user_id = $user_id");
    $cart = [];
    while($row = $result->fetch_assoc()) {
        $cart[] = [
            'food_id' => $row['food_id'],
            'quantity' => (int)$row['quantity'],
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => $row['image']
        ];
    }
    echo json_encode(['success' => true, 'cart' => $cart]);
    exit;
}

// =============================================
// DELETE - Remove item from cart
// =============================================
if($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $food_id = (int)$data['food_id'];
    $conn->query("DELETE FROM cart WHERE user_id = $user_id AND food_id = $food_id");
    
    // Return updated cart
    $result = $conn->query("SELECT c.*, f.name, f.price, f.image FROM cart c JOIN foods f ON c.food_id = f.id WHERE c.user_id = $user_id");
    $cart = [];
    while($row = $result->fetch_assoc()) {
        $cart[] = [
            'food_id' => $row['food_id'],
            'quantity' => (int)$row['quantity'],
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => $row['image']
        ];
    }
    echo json_encode(['success' => true, 'cart' => $cart]);
    exit;
}
?>