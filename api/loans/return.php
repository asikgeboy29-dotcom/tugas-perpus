<?php
require_once '../../config/database.php';

parse_str(file_get_contents("php://input"), $input);
$id = intval($input['id'] ?? 0);

if (!$id) {
    json_response(['status' => 'error', 'message' => 'ID tidak ditemukan'], 400);
}

$stmt = $conn->prepare("UPDATE loans SET return_date = CURDATE() WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    json_response(['status' => 'success']);
}

json_response(['status' => 'error', 'message' => $conn->error], 500);
?>
