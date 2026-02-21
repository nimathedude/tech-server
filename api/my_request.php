<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("SELECT * FROM service_requests WHERE user_id = ? ORDER BY request_id DESC");
$stmt->execute([$user_id]);
$reqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

respond(["requests" => $reqs]);
