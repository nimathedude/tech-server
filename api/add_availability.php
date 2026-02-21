<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$from = $input["available_from"] ?? "";
$to   = $input["available_to"] ?? "";

$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

if(!$from || !$to) respond(["error"=>"available_from & available_to required"], 400);

$pdo->prepare("
  INSERT INTO availability(specialist_id, available_from, available_to, status)
  VALUES(?,?,?,'free')
")->execute([(int)$sp["specialist_id"], $from, $to]);

respond(["ok"=>true]);
