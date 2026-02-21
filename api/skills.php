<?php
require __DIR__ . "/bootstrap.php";
$stmt = $pdo->query("SELECT skill_id, skill_name FROM skills ORDER BY skill_name ASC");
respond(["skills" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
