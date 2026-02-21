<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

$stmt2 = $pdo->prepare("
  SELECT availability_id, available_from, available_to, status
  FROM availability
  WHERE specialist_id=?
  ORDER BY availability_id DESC
");
$stmt2->execute([(int)$sp["specialist_id"]]);

respond(["availability" => $stmt2->fetchAll(PDO::FETCH_ASSOC)]);
