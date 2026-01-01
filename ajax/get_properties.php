<?php
require_once __DIR__ . '/../conn.php';
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

$results = $db->posts()->where('type','property')->where('status','published')->order('id desc');

if(count($results) > 0){
foreach($results as $row){
  echo json_encode([
    "data" => $results
]);
}
}else{
  echo json_encode([
    "data" => "No properties found !"
  ]);
}


?>
