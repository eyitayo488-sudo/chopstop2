<?php
// =============================================
// FILE: api/foods.php
// PURPOSE: Returns all available food items as JSON
// Used by menu.php and home.php to display food items dynamically
// Only returns items with status='available'
// =============================================

header('Content-Type: application/json');
include '../includes/db.php';

// Fetch all available foods from database
$result = $conn->query("SELECT id, name, description, price, category, image FROM foods WHERE status='available'");

$foods = [];
while($row = $result->fetch_assoc()) {
    $foods[] = $row;
}

// Return as JSON for JavaScript to use
echo json_encode($foods);
?>