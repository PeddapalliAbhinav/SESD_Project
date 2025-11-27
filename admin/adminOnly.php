<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include admin credentials
require_once("secret.php");

// Check if session variables exist
if (!isset($_SESSION['adminUser']) || !isset($_SESSION['adminPassword'])) {
    header("Location: adminLoginForm.php");
    exit();
}

// Check if session values match the correct admin values
if ($_SESSION['adminUser'] !== ADMINUSER || $_SESSION['adminPassword'] !== ADMINPASSWORD) {
    header("Location: adminLoginForm.php");
    exit();
}

// If everything is correct, allow access
?>
