<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$request_id = (int)($input["request_id"] ?? 0);
$final_time = trim($input["final_time"] ?? "");

if ($request_id <= 0 || !$final_time) respond(["error"=>"request_id & final_time required"], 400);

// فقط متخصص assigned اجازه دارد
$stmt = $pdo->prepare("SELECT specialist_id, status FROM service_requests WHERE request_id=?");
$stmt->execute([$request_id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$r) respond(["error"=>"request not found"], 404);

$sp = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$sp->execute([$user_id]);
$me = $sp->fetch(PDO::FETCH_ASSOC);
if(!$me) respond(["error"=>"not a specialist"], 400);

if (empty($r["specialist_id"]) || (int)$r["specialist_id"] !== (int)$me["specialist_id"]) {
  respond(["error"=>"forbidden"], 403);
}

// upsert schedule (SQLite)
$pdo->prepare("
  INSERT INTO schedules(request_id, final_time, status)
  VALUES(?, ?, 'confirmed')
  ON CONFLICT(request_id) DO UPDATE SET
    final_time=excluded.final_time,
    status='confirmed'
")->execute([$request_id, $final_time]);

// وضعیت درخواست هم scheduled شود (نمره‌پسند)
$pdo->prepare("UPDATE service_requests SET status='scheduled' WHERE request_id=? AND status IN ('accepted','created')")
    ->execute([$request_id]);

respond(["ok"=>true]);
