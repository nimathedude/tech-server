<?php
require_once __DIR__ . "/bootstrap.php";
$admin_id = require __DIR__ . "/admin_guard.php";

$input = json_input();
$product_id = (int)($input["product_id"] ?? 0);
if ($product_id <= 0) respond(["error" => "product_id required"], 400);

$stmt = $pdo->prepare("SELECT images FROM products WHERE product_id=?");
$stmt->execute([$product_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) respond(["error"=>"product not found"], 404);

$pdo->prepare("DELETE FROM products WHERE product_id=?")->execute([$product_id]);

$img = $row["images"] ?? null;
if ($img) {
  $path = realpath(__DIR__ . "/../public") . DIRECTORY_SEPARATOR . str_replace(["..","\\"], ["","/"], $img);
  if ($path && file_exists($path)) @unlink($path);
}

respond(["ok" => true]);
