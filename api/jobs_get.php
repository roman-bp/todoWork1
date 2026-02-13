<?php
header("Content-Type: application/json; charset=utf-8");
ini_set('display_errors', '0');

$host = "127.0.0.1";
$user = "rudycc";
$pass = "GHJnjrjk24";
$db   = "rudycc_1";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error"=>"DB connect failed"], JSON_UNESCAPED_UNICODE);
  exit;
}
$conn->set_charset("utf8mb4");

$sql = "
SELECT
  j.id,
  j.class,
  j.address,
  j.contact_name,
  j.phone,
  j.notes
FROM jobs j
ORDER BY j.id DESC
";

$res = $conn->query($sql);
if (!$res) {
  http_response_code(500);
  echo json_encode(["error"=>"Query failed"], JSON_UNESCAPED_UNICODE);
  exit;
}

$out = [];

while ($j = $res->fetch_assoc()) {
  $jid = intval($j["id"]);

  $docs = [];
  $dr = $conn->query("SELECT id, file_path FROM job_files WHERE job_id=".$jid." ORDER BY id DESC");

  if ($dr) {
    while ($d = $dr->fetch_assoc()) {
      $docs[] = [
        "id" => intval($d["id"]),
        "path" => $d["file_path"]
      ];
    }
  }

  $j["documents"] = $docs;
  $out[] = $j;
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
