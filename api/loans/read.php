<?php
require_once '../../config/database.php';

$sql = "SELECT l.*, b.title AS book_title
        FROM loans l
        JOIN books b ON b.id = l.book_id
        ORDER BY l.id DESC";

$res = $conn->query($sql);
$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

json_response(['status' => 'success', 'data' => $data]);
?>
