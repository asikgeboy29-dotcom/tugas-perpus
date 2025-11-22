<?php
require_once '../../config/database.php';


parse_str(file_get_contents('php://input'), $input);
$id = intval($input['id'] ?? 0);
$title = trim($input['title'] ?? '');
$author = trim($input['author'] ?? '');
$year = intval($input['year'] ?? 0);


if (!$id || !$title || !$author || !$year) {
json_response(['status' => 'error', 'message' => 'Data tidak lengkap'], 400);
}


$stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, year = ? WHERE id = ?");
$stmt->bind_param('ssii', $title, $author, $year, $id);
$ok = $stmt->execute();


if ($ok) json_response(['status' => 'success', 'message' => 'Buku berhasil diupdate']);
json_response(['status' => 'error', 'message' => 'Gagal update buku'], 500);