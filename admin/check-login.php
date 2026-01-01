<?php
// Check if admin login session exists
if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    // Optional: add a message or cookie alert
    setcookie('login_msg', "Please login to access this page.", time() + 5);
    
    // Redirect to login page
    header("Location: login.php");
    exit;
}
?>