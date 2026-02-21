<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$request_id = (int)($input["request_id"] ?? 0);
if ($request_id <= 0) respond(["error" => "request_id required"], 400);

// request (با ستون‌های واقعی)
$stmt = $pdo->prepare("
  SELECT
    request_id, user_id, specialist_id,
    service_type, priority_level, status,
    problem_description, service_address,
    created_at
  FROM service_requests
  WHERE request_id = ?
");
$stmt->execute([$request_id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) respond(["error" => "request not found"], 404);

// authorization: customer owner OR specialist assigned
$allowed = ((int)$r["user_id"] === $user_id);

if (!$allowed && !empty($r["specialist_id"])) {
  $sp = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
  $sp->execute([$user_id]);
  $me = $sp->fetch(PDO::FETCH_ASSOC);
  if ($me && (int)$me["specialist_id"] === (int)$r["specialist_id"]) $allowed = true;
}

if (!$allowed) respond(["error" => "forbidden"], 403);

// schedule (ستون‌های واقعی)
$sq = $pdo->prepare("
  SELECT request_id, proposed_time_1, proposed_time_2, proposed_time_3, final_time, status
  FROM schedules
  WHERE request_id=?
");
$sq->execute([$request_id]);
$schedule = $sq->fetch(PDO::FETCH_ASSOC) ?: null;

// report (ستون‌های واقعی)
$rq = $pdo->prepare("
  SELECT request_id, report_content, final_cost, completion_date
  FROM technical_reports
  WHERE request_id=?
");
$rq->execute([$request_id]);
$report = $rq->fetch(PDO::FETCH_ASSOC) ?: null;

respond([
  "request" => $r,
  "schedule" => $schedule,
  "report" => $report
]);
