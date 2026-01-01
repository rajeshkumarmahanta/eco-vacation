<?php
session_start();

// Check if admin is logged in
if (isset($_SESSION['admin_id'])) {

    // Unset only admin-related sessions
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_name']);
    unset($_SESSION['admin_email']);

    // Optionally destroy the whole session (recommended for security)
    session_destroy();
        setcookie('login_msg', "Logout successfully.", time() + 5);
    
    // Redirect to login page
    header("Location: login.php");
    exit;

} else {
    // If no admin session exists, redirect directly
    header("Location: login.php");
    exit;
}
?>
