<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->query("
  SELECT request_id, service_type, priority_level, status, problem_description, created_at
  FROM service_requests
  WHERE specialist_id IS NULL AND status='created'
  ORDER BY request_id DESC
");
respond(["requests" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
