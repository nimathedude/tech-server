<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$rating = (int)($input["rating"] ?? 0);
$comment = trim($input["comment"] ?? "");
$product_id = $input["product_id"] ?? null;
$specialist_id = $input["specialist_id"] ?? null;

if ($rating < 1 || $rating > 5) respond(["error"=>"Bad rating"], 400);
if (($product_id ? 1 : 0) + ($specialist_id ? 1 : 0) !== 1) respond(["error"=>"Choose product OR specialist"], 400);

$stmt = $pdo->prepare("
  INSERT INTO reviews(user_id, product_id, specialist_id, rating, comment)
  VALUES(?,?,?,?,?)
");
$stmt->execute([$user_id, $product_id, $specialist_id, $rating, $comment]);
respond(["review_id" => (int)$pdo->lastInsertId()]);
