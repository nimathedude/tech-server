<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") { exit; }

$DB_PATH = __DIR__ . "/../db/database.sqlite";

try {
  $pdo = new PDO("sqlite:" . $DB_PATH);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec("PRAGMA foreign_keys = ON;");
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(["error" => "DB connection failed"]);
  exit;
}

function json_input(): array {
  $raw = file_get_contents("php://input");
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

function respond($data, int $code = 200): void {
  http_response_code($code);
  echo json_encode($data);
  exit;
}

function auth_header(): string {
  $candidates = [
    $_SERVER["HTTP_AUTHORIZATION"] ?? "",
    $_SERVER["REDIRECT_HTTP_AUTHORIZATION"] ?? ""
  ];

  if (function_exists("apache_request_headers")) {
    $headers = apache_request_headers();
    $candidates[] = $headers["Authorization"] ?? $headers["authorization"] ?? "";
  }

  foreach ($candidates as $value) {
    if ($value !== "") return trim($value);
  }

  return "";
}

function require_auth(): int {
  // For this class project, the token is the user_id.
  // Apache on XAMPP may expose Authorization through different server vars.
  $hdr = auth_header();
  if (!preg_match("/Bearer\s+(\d+)/", $hdr, $m)) respond(["error"=>"Unauthorized"], 401);
  return (int)$m[1];
}
