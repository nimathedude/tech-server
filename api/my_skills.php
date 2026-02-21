<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

$stmt2 = $pdo->prepare("
  SELECT sk.skill_id, sk.skill_name
  FROM specialist_skills ss
  JOIN skills sk ON sk.skill_id = ss.skill_id
  WHERE ss.specialist_id = ?
  ORDER BY sk.skill_name
");
$stmt2->execute([(int)$sp["specialist_id"]]);

respond(["skills" => $stmt2->fetchAll(PDO::FETCH_ASSOC)]);
