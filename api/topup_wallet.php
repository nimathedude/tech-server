<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$amount = (float)($input["amount"] ?? 0);
if ($amount <= 0) respond(["error"=>"amount>0 required"], 400);

try {
  $pdo->beginTransaction();

  $pdo->prepare("UPDATE wallets SET balance = balance + ?, last_updated=datetime('now') WHERE user_id=?")
      ->execute([$amount, $user_id]);

  // ثبت تراکنش شارژ
  $pdo->prepare("
    INSERT INTO transactions(user_id, payment_type, amount, status)
    VALUES(?,?,?, 'success')
  ")->execute([$user_id, "gateway", $amount]);

  $pdo->commit();
  respond(["ok"=>true, "amount"=>$amount]);
} catch (Exception $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  respond(["error"=>"topup_failed"], 400);
}
