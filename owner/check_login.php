<?php
// Check if admin login session exists
if (!isset($_SESSION['owner'])) {
    // Optional: add a message or cookie alert
    $cookie = [
            'color' => 'success',
            'msg' => 'Please login first !'
        ];
    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
    redirectTo(SITE_URL . "login");
    exit;
}
?>