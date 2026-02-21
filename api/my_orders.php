<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("
  SELECT
    o.order_id, o.order_date, o.total_amount, o.status,
    s.shipment_id, s.tracking_code, s.shipping_method, s.status AS shipment_status, s.shipped_date, s.delivered_date
  FROM orders o
  LEFT JOIN shipments s ON s.order_id = o.order_id
  WHERE o.user_id = ?
  ORDER BY o.order_id DESC
");
$stmt->execute([$user_id]);

respond(["orders" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
