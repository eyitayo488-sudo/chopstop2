<?php
// =============================================
// FILE: logout.php (Customer logout)
// PURPOSE: Destroys customer session and redirects to homepage
// =============================================

session_start();     // Start session to access it
session_destroy();   // Destroy all session data
header('Location: index.php');  // Redirect to landing page
exit;               // Stop script execution
?>