<?php
require_once '../../config/database.php';


$sql = "SELECT * FROM books ORDER BY id DESC";
$res = $conn->query($sql);


$rows = [];
while ($r = $res->fetch_assoc()) {
$rows[] = $r;
}


json_response(['status' => 'success', 'data' => $rows]);