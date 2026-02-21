<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();
$input = json_input();

$skill_id = (int)($input["skill_id"] ?? 0);
if($skill_id<=0) respond(["error"=>"skill_id required"], 400);

$stmt = $pdo->prepare("SELECT specialist_id FROM specialist_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$sp) respond(["error"=>"not a specialist"], 400);

try{
  $pdo->prepare("INSERT INTO specialist_skills(specialist_id, skill_id) VALUES(?,?)")
      ->execute([(int)$sp["specialist_id"], $skill_id]);
  respond(["ok"=>true]);
}catch(Exception $e){
  respond(["ok"=>true, "note"=>"already added"]);
}
