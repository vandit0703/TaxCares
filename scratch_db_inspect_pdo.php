<?php
$pdo = new PDO("mysql:host=localhost;dbname=1taxcares;charset=utf8", "root", "");
$stmt = $pdo->query("SELECT * FROM gst_parties");
$parties = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($parties, JSON_PRETTY_PRINT);
