<?php
require 'NotORM.php';
$username = "root";
$password = "";
$data_base = "eco_vacation";
$pdo = new PDO("mysql:host=localhost;dbname=$data_base;charset=utf8", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db = new NotORM($pdo);
