<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$order_id = (int)($input["order_id"] ?? 0);
$method = $input["shipping_method"] ?? "post";

if ($order_id <= 0) respond(["error"=>"order_id required"], 400);

try {
  // سفارش باید paid باشه و مال همین کاربر
  $stmt = $pdo->prepare("SELECT status FROM orders WHERE order_id=? AND user_id=?");
  $stmt->execute([$order_id, $user_id]);
  $o = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$o) respond(["error"=>"Order not found"], 404);
  if ($o["status"] !== "paid") respond(["error"=>"Order must be paid first"], 400);

  $tracking = "TRK-" . $order_id . "-" . time();

  $pdo->prepare("
    INSERT INTO shipments(order_id, shipping_method, tracking_code, status, shipped_date)
    VALUES(?,?,?,?, datetime('now'))
  ")->execute([$order_id, $method, $tracking, "shipped"]);

  $pdo->prepare("UPDATE orders SET status='shipped' WHERE order_id=?")->execute([$order_id]);

  respond(["ok"=>true, "tracking_code"=>$tracking]);
} catch (Exception $e) {
  respond(["error"=>"shipment_failed", "detail"=>$e->getMessage()], 400);
}
