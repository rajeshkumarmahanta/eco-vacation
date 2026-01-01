<?php
require_once __DIR__ . '/../conn.php';

header("Content-Type: application/json");

/* -----------------------------
   Check owner session
----------------------------- */
if (empty($_SESSION['owner']['id'])) {
    echo json_encode([]);
    exit;
}

$ownerId = (int) $_SESSION['owner']['id'];

/* -----------------------------
   Fetch owner
----------------------------- */
$owner = $db->owners()
    ->where('id', $ownerId)
    ->fetch();

if (!$owner) {
    echo json_encode([]);
    exit;
}

/* -----------------------------
   Owner properties
----------------------------- */
$properties = json_decode($owner['properties'], true);

if (!is_array($properties) || empty($properties)) {
    echo json_encode([]);
    exit;
}

/* -----------------------------
   Calculate guest distribution
----------------------------- */
$row = $db->booking()
    ->select("
        COALESCE(SUM(adult),0) AS adults,
        COALESCE(SUM(children),0) AS children,
        COALESCE(SUM(babies),0) AS babies
    ")
    ->where("property_id", $properties)
    ->fetch();

/* -----------------------------
   Output
----------------------------- */
echo json_encode([
    'adults'   => (int)$row['adults'],
    'children' => (int)$row['children'],
    'babies'   => (int)$row['babies']
]);
exit;
