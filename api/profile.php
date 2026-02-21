<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$user = $pdo->prepare("SELECT user_id, first_name, last_name, email, user_type FROM users WHERE user_id=?");
$user->execute([$user_id]);
$u = $user->fetch(PDO::FETCH_ASSOC);
if(!$u) respond(["error"=>"user not found"], 404);

// wallet
$wq = $pdo->prepare("SELECT balance, last_updated FROM wallets WHERE user_id=?");
$wq->execute([$user_id]);
$wallet = $wq->fetch(PDO::FETCH_ASSOC);

// orders + shipment
$oq = $pdo->prepare("
  SELECT
    o.order_id, o.order_date, o.total_amount, o.status,
    s.tracking_code, s.status AS shipment_status, s.shipped_date, s.delivered_date
  FROM orders o
  LEFT JOIN shipments s ON s.order_id = o.order_id
  WHERE o.user_id=?
  ORDER BY o.order_id DESC
  LIMIT 10
");
$oq->execute([$user_id]);
$orders = $oq->fetchAll(PDO::FETCH_ASSOC);

// transactions
$tq = $pdo->prepare("
  SELECT transaction_id, payment_type, amount, status, payment_date, order_id, request_id
  FROM transactions
  WHERE user_id=?
  ORDER BY transaction_id DESC
  LIMIT 10
");
$tq->execute([$user_id]);
$transactions = $tq->fetchAll(PDO::FETCH_ASSOC);

// service requests
$srq = $pdo->prepare("
  SELECT request_id, service_type, priority_level, status, created_at, specialist_id
  FROM service_requests
  WHERE user_id=?
  ORDER BY request_id DESC
  LIMIT 10
");
$srq->execute([$user_id]);
$requests = $srq->fetchAll(PDO::FETCH_ASSOC);

// specialist extras (اگر متخصص بود)
$specialist = null;
if (($u["user_type"] ?? "") === "specialist") {
$spq = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
  $spq->execute([$user_id]);
  $sp = $spq->fetch(PDO::FETCH_ASSOC);

  if ($sp) {
    $sid = (int)$sp["specialist_id"];

    $skq = $pdo->prepare("
      SELECT sk.skill_name
      FROM specialist_skills ss
      JOIN skills sk ON sk.skill_id = ss.skill_id
      WHERE ss.specialist_id=?
      ORDER BY sk.skill_name
    ");
    $skq->execute([$sid]);
    $skills = array_map(fn($r) => $r["skill_name"], $skq->fetchAll(PDO::FETCH_ASSOC));

    $avq = $pdo->prepare("
      SELECT availability_id, available_from, available_to, status
      FROM availability
      WHERE specialist_id=?
      ORDER BY availability_id DESC
      LIMIT 10
    ");
    $avq->execute([$sid]);
    $availability = $avq->fetchAll(PDO::FETCH_ASSOC);

    $specialist = [
      "specialist_id" => $sid,
      "skills" => $skills,
      "availability" => $availability
    ];
  }
}

respond([
  "user" => $u,
  "wallet" => $wallet,
  "orders" => $orders,
  "transactions" => $transactions,
  "service_requests" => $requests,
  "specialist" => $specialist
]);
