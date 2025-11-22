<?php
require_once '../../config/database.php';


$input = json_decode(file_get_contents('php://input'), true);
$title = trim($input['title'] ?? '');
$author = trim($input['author'] ?? '');
$year = intval($input['year'] ?? 0);


if (!$title || !$author || !$year) {
json_response(['status' => 'error', 'message' => 'Data tidak lengkap'], 400);
}


$stmt = $conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
$stmt->bind_param('ssi', $title, $author, $year);
$ok = $stmt->execute();


if ($ok) {
json_response(['status' => 'success', 'message' => 'Buku berhasil ditambahkan', 'id' => $stmt->insert_id]);
} else {
json_response(['status' => 'error', 'message' => 'Gagal menambah buku'], 500);
}