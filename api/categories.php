<?php
require __DIR__ . "/bootstrap.php";

$stmt = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
respond(["categories" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
