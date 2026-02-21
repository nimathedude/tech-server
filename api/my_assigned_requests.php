<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

// specialist_id مربوط به این user
$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

$specialist_id = (int)$sp["specialist_id"];

$stmt2 = $pdo->prepare("
  SELECT request_id, service_type, priority_level, status, created_at, specialist_id
  FROM service_requests
  WHERE specialist_id = ?
  ORDER BY request_id DESC
");
$stmt2->execute([$specialist_id]);

respond(["requests" => $stmt2->fetchAll(PDO::FETCH_ASSOC)]);
