<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$request_id = (int)($input["request_id"] ?? 0);
$report_content = trim($input["report_content"] ?? "");
$final_cost = $input["final_cost"] ?? null;

if ($request_id <= 0 || !$report_content || $final_cost === null) {
  respond(["error"=>"request_id, report_content, final_cost required"], 400);
}

// فقط متخصص assigned اجازه دارد
$stmt = $pdo->prepare("SELECT specialist_id FROM service_requests WHERE request_id=?");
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

// upsert report (SQLite)
$pdo->prepare("
  INSERT INTO technical_reports(request_id, report_content, final_cost, completion_date)
  VALUES(?, ?, ?, datetime('now'))
  ON CONFLICT(request_id) DO UPDATE SET
    report_content=excluded.report_content,
    final_cost=excluded.final_cost,
    completion_date=datetime('now')
")->execute([$request_id, $report_content, $final_cost]);

$pdo->prepare("UPDATE service_requests SET status='done' WHERE request_id=?")->execute([$request_id]);

respond(["ok"=>true]);
