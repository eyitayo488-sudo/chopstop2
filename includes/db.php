<?php
// =============================================
// FILE: includes/db.php
// PURPOSE: Database connection settings
// This file is included in any page that needs database access
// IMPORTANT: Change database name/password to match your setup
// =============================================

$host = 'localhost';      // Database server (usually localhost)
$user = 'root';           // Database username (default for XAMPP/WAMP is 'root')
$pass = '';               // Database password (default is empty for XAMPP)
$dbname = 'chopspot_db2'; // YOUR DATABASE NAME - currently set to 'chopspot_db2'

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection - if fails, display error message
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>