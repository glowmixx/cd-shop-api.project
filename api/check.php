<?php
header('Content-Type: application/json');
echo json_encode([
    'FILES' => $_FILES,
    'POST' => $_POST,
    'CONTENT_TYPE' => $_SERVER['CONTENT_TYPE'] ?? 'none'
]);