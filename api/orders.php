<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();
$items = $input["items"] ?? []; // [{product_id, quantity}]

if (!is_array($items) || count($items) === 0) respond(["error"=>"Empty cart"], 400);

try {
  $pdo->beginTransaction();

  $pdo->prepare("INSERT INTO orders(user_id,status,total_amount) VALUES(?,?,0)")
      ->execute([$user_id, "pending"]);
  $order_id = (int)$pdo->lastInsertId();

  $total = 0.0;

  $getP = $pdo->prepare("SELECT price, stock_quantity FROM products WHERE product_id=?");
  $updS = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id=? AND stock_quantity >= ?");
  $insI = $pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)");

  foreach ($items as $it) {
    $pid = (int)($it["product_id"] ?? 0);
    $qty = (int)($it["quantity"] ?? 0);
    if ($pid <= 0 || $qty <= 0) throw new Exception("Bad item");

    $getP->execute([$pid]);
    $p = $getP->fetch(PDO::FETCH_ASSOC);
    if (!$p) throw new Exception("Product not found");

    // کم‌کد: کنترل موجودی با UPDATE شرطی
    $ok = $updS->execute([$qty, $pid, $qty]);
    if ($updS->rowCount() === 0) throw new Exception("Insufficient stock");

    $unit = (float)$p["price"];
    $insI->execute([$order_id, $pid, $qty, $unit]);
    $total += $unit * $qty;
  }

  $pdo->prepare("UPDATE orders SET total_amount=? WHERE order_id=?")->execute([$total, $order_id]);

  $pdo->commit();
  respond(["order_id"=>$order_id, "total"=>$total]);
} catch (Exception $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  respond(["error"=>"Order failed", "detail"=>$e->getMessage()], 400);
}
