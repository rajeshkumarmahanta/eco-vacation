<?php
include("conn.php");
session_start();

// Unset login sessions if exist
if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
}

if (isset($_SESSION['owner'])) {
    unset($_SESSION['owner']);
}

// Destroy session if any login existed
session_destroy();

// Set success cookie
$cookie = [
    'color' => 'success',
    'msg'   => 'Logout successful!'
];

setcookie('alert_data', json_encode($cookie), time() + 5, "/");

// Redirect to login
redirectTo(SITE_URL . "login");
exit;
?>