<?php
header("Content-Type: application/json; charset=utf-8");
ini_set('display_errors', '0');

function out($arr, $code = 200) {
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

$host = "127.0.0.1";
$user = "rudycc";
$pass = "GHJnjrjk24";
$db   = "rudycc_1";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) out(["ok"=>false,"error"=>"DB connect failed"],500);
$conn->set_charset("utf8mb4");

$class        = trim($_POST["class"] ?? "");
$address      = trim($_POST["address"] ?? "");
$contact_name = trim($_POST["contact_name"] ?? "");
$phone        = trim($_POST["phone"] ?? "");
$notes        = trim($_POST["notes"] ?? "");

if ($class === "" || $address === "") {
  out(["ok"=>false,"error"=>"class/address required"],400);
}

$stmt = $conn->prepare("
  INSERT INTO jobs (class, address, contact_name, phone, notes)
  VALUES (?, ?, ?, ?, ?)
");
if (!$stmt) out(["ok"=>false,"error"=>"prepare failed"],500);

$stmt->bind_param("sssss", $class, $address, $contact_name, $phone, $notes);

if (!$stmt->execute()) {
  out(["ok"=>false,"error"=>"insert failed"],500);
}

$id = $stmt->insert_id;
$stmt->close();

out(["ok"=>true,"job_id"=>$id]);
