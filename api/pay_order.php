<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$order_id = (int)($input["order_id"] ?? 0);
$method  = $input["payment_type"] ?? "wallet"; // wallet|card|cash|gateway

if ($order_id <= 0) respond(["error"=>"order_id required"], 400);

try {
  $pdo->beginTransaction();

  // سفارش مال همین کاربره؟
  $stmt = $pdo->prepare("SELECT total_amount, status FROM orders WHERE order_id=? AND user_id=?");
  $stmt->execute([$order_id, $user_id]);
  $order = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$order) throw new Exception("Order not found");

  if ($order["status"] !== "pending") throw new Exception("Order not pending");

  $amount = (float)$order["total_amount"];

  // اگر پرداخت با کیف پول بود، موجودی رو کم کن
  if ($method === "wallet") {
    $upd = $pdo->prepare("UPDATE wallets SET balance = balance - ?, last_updated=datetime('now') WHERE user_id=? AND balance >= ?");
    $upd->execute([$amount, $user_id, $amount]);
    if ($upd->rowCount() === 0) throw new Exception("Insufficient wallet balance");
  }

  // ثبت تراکنش
  $pdo->prepare("
    INSERT INTO transactions(user_id, order_id, payment_type, amount, status)
    VALUES(?,?,?,?, 'success')
  ")->execute([$user_id, $order_id, $method, $amount]);

  // آپدیت وضعیت سفارش
  $pdo->prepare("UPDATE orders SET status='paid' WHERE order_id=?")->execute([$order_id]);

  $pdo->commit();
  respond(["ok"=>true, "order_id"=>$order_id, "paid"=>$amount]);
} catch (Exception $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  respond(["error"=>"payment_failed", "detail"=>$e->getMessage()], 400);
}
