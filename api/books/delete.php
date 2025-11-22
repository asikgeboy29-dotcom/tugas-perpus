<?php
require_once '../../config/database.php';


parse_str(file_get_contents('php://input'), $input);
$id = intval($input['id'] ?? 0);
if (!$id) json_response(['status' => 'error', 'message' => 'ID tidak ditemukan'], 400);


$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param('i', $id);
$ok = $stmt->execute();


if ($ok) json_response(['status' => 'success', 'message' => 'Buku berhasil dihapus']);
json_response(['status' => 'error', 'message' => 'Gagal hapus buku'], 500);