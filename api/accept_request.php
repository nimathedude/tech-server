<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$request_id = (int)($input["request_id"] ?? 0);
if($request_id <= 0) respond(["error"=>"request_id required"], 400);

// specialist_id مربوط به این user
$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

$specialist_id = (int)$sp["specialist_id"];

// پذیرش درخواست (فقط اگر هنوز accept نشده)
$upd = $pdo->prepare("
  UPDATE service_requests
  SET specialist_id=?, status='accepted'
  WHERE request_id=? AND specialist_id IS NULL AND status='created'
");
$upd->execute([$specialist_id, $request_id]);

if($upd->rowCount() === 0){
  respond(["error"=>"cannot accept (already accepted or not in created status)"], 400);
}

respond(["ok"=>true]);
