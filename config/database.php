<?php
// sesuaikan credential DB
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'perpustakaan';


$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
http_response_code(500);
echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal']);
exit;
}


// default header untuk API
header('Content-Type: application/json; charset=utf-8');


function json_response($data, $code = 200) {
http_response_code($code);
echo json_encode($data);
exit;
}


?>