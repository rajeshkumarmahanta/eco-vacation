<?php
require_once __DIR__ . '/../conn.php';
header("Content-Type: application/json");
function clean($str){
    return htmlspecialchars(trim($str));
}

// Validate
if($_SERVER['REQUEST_METHOD'] != "POST"){
    echo json_encode(["status"=>"error", "message"=>"Invalid request"]);
    exit;
}

// Clean input
$user_id        = clean($_POST['user_id']);
$property_id       = clean($_POST['property_id']);
$price          = clean($_POST['price']);
$total_guest    = clean($_POST['total_guest']);
$adult          = clean($_POST['adult']);
$children       = clean($_POST['children']);
$babies         = clean($_POST['baby']);
$checkin        = clean($_POST['checkin']);
$checkout       = clean($_POST['checkout']);
$special_request = clean($_POST['special_request']);
$payment_status = 'partially paid';
// Convert dates d-m-Y → Y-m-d

$insert = $db->booking()->insert([
    "property_id"       => $property_id,
    "user_id"        => $user_id,
    "price"        => $price,
    "total_guest"    => $total_guest,
    "babies"         => $babies,
    "adult"          => $adult,
    "children"       => $children,
    "checkin"        => $checkin,
    "checkout"       => $checkout,
    "special_request"=> $special_request,
    "payment_status"=> $payment_status,
]);

if($insert){
    echo json_encode([
        "status" => "success",
        "message" => "Booking stored successfully!",
        "booking_id" => $insert["id"]   // return last inserted ID
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to store booking"]);
}

?>
