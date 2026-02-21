<?php
require __DIR__ . "/bootstrap.php";
$user_id = require_auth();

$stmt = $pdo->prepare("SELECT balance, last_updated FROM wallets WHERE user_id=?");
$stmt->execute([$user_id]);
$w = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$w) respond(["error"=>"wallet not found"], 404);
respond(["wallet"=>$w]);
