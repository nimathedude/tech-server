<?php
require __DIR__ . "/bootstrap.php";

$category_id = $_GET["category_id"] ?? null;

if ($category_id) {
  $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id=? ORDER BY product_id DESC");
  $stmt->execute([(int)$category_id]);
} else {
  $stmt = $pdo->query("SELECT * FROM products ORDER BY product_id DESC");
}
respond(["products" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
