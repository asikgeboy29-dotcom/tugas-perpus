<?php
require_once '../../config/database.php';


json_response([
'endpoints' => [
'GET /api/books/read.php',
'POST /api/books/create.php',
'PUT /api/books/update.php',
'DELETE /api/books/delete.php',
]
]);