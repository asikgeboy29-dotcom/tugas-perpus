<?php
require_once '../../config/database.php';

$input = json_decode(file_get_contents("php://input"), true);

$book_id = intval($input['book_id'] ?? 0);
$borrower = trim($input['borrower'] ?? '');

if (!$book_id || !$borrower) {
    json_response(['status' => 'error', 'message' => 'Data tidak lengkap'], 400);
}

$stmt = $conn->prepare("INSERT INTO loans (book_id, borrower, loan_date) VALUES (?, ?, CURDATE())");
$stmt->bind_param("is", $book_id, $borrower);

if ($stmt->execute()) {
    json_response(['status' => 'success', 'id' => $stmt->insert_id]);
}

json_response(['status' => 'error', 'message' => $conn->error], 500);
?>
