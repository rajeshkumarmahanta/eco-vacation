<?php
require_once __DIR__ . '/../conn.php';

header("Content-Type: application/json");

if (empty($_SESSION['owner']['id'])) {
    echo json_encode([]);
    exit;
}

$owner_session_id = (int) $_SESSION['owner']['id'];

$owner = $db->owners()
    ->where('id', $owner_session_id)
    ->fetch();

if (!$owner) {
    echo json_encode([]);
    exit;
}

$properties = json_decode($owner['properties'], true);

if (!is_array($properties) || empty($properties)) {
    echo json_encode([]);
    exit;
}

$data = [];

$result = $db->booking()
    ->select("
        DATE_FORMAT(created_at, '%b %Y') AS month,
        COUNT(id) AS bookings,
        COALESCE(SUM(price),0) AS earning
    ")
    ->where("property_id", $properties)
    ->group("YEAR(created_at), MONTH(created_at)")
    ->order("created_at ASC");

foreach ($result as $row) {
    $data[] = [
        'month'    => $row['month'],
        'bookings' => (int)$row['bookings'],
        'earning'  => (int)$row['earning']
    ];
}

echo json_encode($data);
exit;
