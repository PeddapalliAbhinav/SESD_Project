<?php
session_start();

// Clear only the admin login session variables
if (isset($_SESSION['basic_is_logged_in'])) {
    unset($_SESSION['basic_is_logged_in']);
}

if (isset($_SESSION['adminUser'])) {
    unset($_SESSION['adminUser']);
}

if (isset($_SESSION['adminPassword'])) {
    unset($_SESSION['adminPassword']);
}

// Destroy entire session
session_destroy();

// Redirect to admin login page
header("Location: adminLoginForm.php");
exit();
?>
