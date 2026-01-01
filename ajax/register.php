<?php
require_once __DIR__ . '/../conn.php';
try {
    // Basic only: Insert (assuming JS validated already)
    $username = strtolower(str_replace(' ', '', $_POST['name'])) . rand(10, 999);

    $insert = $db->users()->insert([
        'name'        => $_POST['name'],
        'username'    => $username,
        'email'       => $_POST['email'],
        'phone'       => $_POST['phone'],
        'nationality' => $_POST['nationality'],
        'gender'      => $_POST['gender'],
        'birthday'    => $_POST['birthday'],
        'password'    => $_POST['password'],
        'address'     => $_POST['address'],
        'status'      => 1
    ]);

    echo json_encode(["status" => "success", "message" => "Successfully Registered!"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Something went wrong!"]);
}
?>
