<?php
require_once __DIR__ . "/bootstrap.php";
$admin_id = require __DIR__ . "/admin_guard.php";



$category_id = (int)($_POST["category_id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$technical_specs = trim($_POST["technical_specs"] ?? "");
$stock_quantity = (int)($_POST["stock_quantity"] ?? 0);
$price = (float)($_POST["price"] ?? 0);
$warranty_info = trim($_POST["warranty_info"] ?? "");
$warranty_expiry = trim($_POST["warranty_expiry"] ?? ""); // TEXT
$discount_percentage = (float)($_POST["discount_percentage"] ?? 0);

if ($category_id <= 0 || $name === "" || $price < 0 || $stock_quantity < 0) {
  respond(["error" => "Invalid input"], 400);
}
if ($discount_percentage < 0 || $discount_percentage > 100) {
  respond(["error" => "discount_percentage must be 0..100"], 400);
}

// upload (optional)
$imagePath = null;
if (!empty($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
  if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
    respond(["error" => "Upload failed", "code" => $_FILES["image"]["error"]], 400);
  }

  $tmp = $_FILES["image"]["tmp_name"];
  $orig = $_FILES["image"]["name"] ?? "file";
  $size = (int)($_FILES["image"]["size"] ?? 0);

  if ($size > 5 * 1024 * 1024) respond(["error" => "Max file size is 5MB"], 400);

  $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
  $allowed = ["jpg","jpeg","png","webp"];
  if (!in_array($ext, $allowed, true)) respond(["error" => "Only jpg/jpeg/png/webp allowed"], 400);

  // مسیر ذخیره داخل public/uploads
  $uploadDir = realpath(__DIR__ . "/../public") . DIRECTORY_SEPARATOR . "uploads";
  if (!$uploadDir) respond(["error" => "public dir not found"], 500);
  if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

  $safeName = "p_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
  $dest = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

  if (!move_uploaded_file($tmp, $dest)) {
    respond(["error" => "Could not save uploaded file"], 500);
  }

  $imagePath = "uploads/" . $safeName;
}

// insert
$stmt = $pdo->prepare("
  INSERT INTO products(
    category_id, name, technical_specs, stock_quantity, price,
    warranty_info, warranty_expiry, discount_percentage, images
  ) VALUES (?,?,?,?,?,?,?,?,?)
");
$stmt->execute([
  $category_id, $name, $technical_specs, $stock_quantity, $price,
  $warranty_info, $warranty_expiry, $discount_percentage, $imagePath
]);

respond(["ok" => true, "product_id" => (int)$pdo->lastInsertId(), "image" => $imagePath]);
