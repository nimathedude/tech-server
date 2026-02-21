<?php
require __DIR__ . "/bootstrap.php";

$input  = json_input();
$action = $_GET["action"] ?? "";

/* =========================
   REGISTER
========================= */
if ($action === "register") {
  $first = trim($input["first_name"] ?? "");
  $last  = trim($input["last_name"] ?? "");
  $email = trim($input["email"] ?? "");
  $pass  = $input["password"] ?? "";
  $type  = $input["user_type"] ?? "customer";

  if (!$first || !$last || !$email || strlen($pass) < 4) {
    respond(["error" => "Invalid input"], 400);
  }

  $hash = password_hash($pass, PASSWORD_BCRYPT);

  try {
    $pdo->beginTransaction();

    // create user
    $stmt = $pdo->prepare("
      INSERT INTO users(first_name, last_name, email, password_hash, user_type)
      VALUES(?,?,?,?,?)
    ");
    $stmt->execute([$first, $last, $email, $hash, $type]);
    $uid = (int)$pdo->lastInsertId();

    // create wallet
    $pdo->prepare("
      INSERT INTO wallets(user_id, balance)
      VALUES(?, 0)
    ")->execute([$uid]);

    // create specialist profile if needed
    if ($type === "specialist") {
      $pdo->prepare("
        INSERT INTO specialist_profiles(user_id)
        VALUES(?)
      ")->execute([$uid]);
    }

    $pdo->commit();

    respond([
      "token"     => (string)$uid,
      "user_id"   => $uid,
      "user_type" => $type
    ]);

  } catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    respond([
      "error"  => "Register failed",
      "detail" => $e->getMessage()
    ], 400);
  }
}

/* =========================
   LOGIN
========================= */
if ($action === "login") {
  $email = trim($input["email"] ?? "");
  $pass  = $input["password"] ?? "";

  $stmt = $pdo->prepare("
    SELECT user_id, password_hash, user_type
    FROM users
    WHERE email = ?
  ");
  $stmt->execute([$email]);
  $u = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$u || !password_verify($pass, $u["password_hash"])) {
    respond(["error" => "Invalid credentials"], 401);
  }

  respond([
    "token"     => (string)$u["user_id"],
    "user_id"   => (int)$u["user_id"],
    "user_type" => $u["user_type"]
  ]);
}

respond(["error" => "Unknown action"], 404);
