<?php
require_once '../../config/database.php';
json_response([
'endpoints' => [
'GET /api/loans/read.php',
'POST /api/loans/create.php',
'PUT /api/loans/return.php'
]
]);