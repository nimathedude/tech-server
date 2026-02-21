<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$type = trim($input["service_type"] ?? "");
$desc = trim($input["problem_description"] ?? "");
$addr = trim($input["service_address"] ?? "");
$prio = $input["priority_level"] ?? "medium";

if (!$type || !$desc) respond(["error"=>"Invalid input"], 400);

$stmt = $pdo->prepare("
  INSERT INTO service_requests(user_id, service_type, problem_description, service_address, priority_level, status)
  VALUES(?,?,?,?,?, 'created')
");
$stmt->execute([$user_id, $type, $desc, $addr, $prio]);

respond(["request_id" => (int)$pdo->lastInsertId()]);
