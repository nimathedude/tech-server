<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("
  SELECT transaction_id, order_id, request_id, payment_type, amount, status, payment_date
  FROM transactions
  WHERE user_id = ?
  ORDER BY transaction_id DESC
");
$stmt->execute([$user_id]);

respond(["transactions" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
