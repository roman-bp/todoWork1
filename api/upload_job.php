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

$job_id = intval($_POST["job_id"] ?? 0);
if ($job_id <= 0) out(["ok"=>false,"error"=>"bad job_id"],400);

if (!isset($_FILES["file"]) || !is_uploaded_file($_FILES["file"]["tmp_name"])) {
  out(["ok"=>false,"error"=>"no file"],400);
}

$storageDir = dirname(__DIR__) . "/storage";
if (!is_dir($storageDir)) @mkdir($storageDir, 0755, true);

$orig = $_FILES["file"]["name"] ?? "file";
$ext  = pathinfo($orig, PATHINFO_EXTENSION);
$ext  = $ext ? strtolower($ext) : "dat";

$safe = "job_" . $job_id . "_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
$dest = $storageDir . "/" . $safe;

if (!move_uploaded_file($_FILES["file"]["tmp_name"], $dest)) {
  out(["ok"=>false,"error"=>"upload failed"],500);
}

$pathForBrowser = "storage/" . $safe;

$st = $conn->prepare("INSERT INTO job_files (job_id, file_path) VALUES (?, ?)");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"],500);

$st->bind_param("is", $job_id, $pathForBrowser);
if (!$st->execute()) out(["ok"=>false,"error"=>"insert file failed"],500);

$file_id = $st->insert_id;
$st->close();

out(["ok"=>true,"file_id"=>$file_id,"path"=>$pathForBrowser]);
