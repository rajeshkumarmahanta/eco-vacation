<?php
require_once __DIR__ . '/../conn.php';
header('Content-Type: application/json');

$year = date('Y');

$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

$bookings = array_fill(0, 12, 0);
$earnings = array_fill(0, 12, 0);
$persons  = array_fill(0, 12, 0);

$data = $db->booking()->where("YEAR(created_at)", $year);

foreach ($data as $row) {
    $m = date('n', strtotime($row['created_at'])) - 1;

    $bookings[$m]++;
    $earnings[$m] += (float)$row['price'];
    $persons[$m]  += (int)$row['total_guest'];
}

echo json_encode([
    'months'   => $months,
    'bookings' => $bookings,
    'earnings' => $earnings,
    'persons'  => $persons
]);