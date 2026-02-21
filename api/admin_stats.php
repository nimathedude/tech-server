<?php
require __DIR__ . "/bootstrap.php";
$admin_id = require __DIR__ . "/admin_guard.php";

// counts
$users = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$orders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$requests = (int)$pdo->query("SELECT COUNT(*) FROM service_requests")->fetchColumn();
$shipments = (int)$pdo->query("SELECT COUNT(*) FROM shipments")->fetchColumn();
$tx = (int)$pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();

// revenue-like (جمع تراکنش‌های موفق)
$sumTx = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE status='success'")->fetchColumn();
$sumTx = (int)$sumTx;

// orders by status
$obs = $pdo->query("
  SELECT status, COUNT(*) AS c
  FROM orders
  GROUP BY status
")->fetchAll(PDO::FETCH_ASSOC);

// requests by status
$rbs = $pdo->query("
  SELECT status, COUNT(*) AS c
  FROM service_requests
  GROUP BY status
")->fetchAll(PDO::FETCH_ASSOC);

// recent users
$recentUsers = $pdo->query("
  SELECT user_id, first_name, last_name, email, user_type
  FROM users
  ORDER BY user_id DESC
  LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// recent orders
$recentOrders = $pdo->query("
  SELECT order_id, user_id, total_amount, status, order_date
  FROM orders
  ORDER BY order_id DESC
  LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

respond([
  "users_count" => $users,
  "orders_count" => $orders,
  "requests_count" => $requests,
  "shipments_count" => $shipments,
  "transactions_count" => $tx,
  "transactions_sum_success" => $sumTx,
  "orders_by_status" => $obs,
  "requests_by_status" => $rbs,
  "recent_users" => $recentUsers,
  "recent_orders" => $recentOrders
]);
