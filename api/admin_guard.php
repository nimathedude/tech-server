<?php

$user_id = require_auth();

$stmt = $pdo->prepare("SELECT user_type FROM users WHERE user_id=?");
$stmt->execute([$user_id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u || ($u["user_type"] ?? "") !== "admin") {
  respond(["error" => "admin only"], 403);
}

return $user_id;
