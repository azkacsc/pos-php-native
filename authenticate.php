<?php
require_once __DIR__ . '/app/functions.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
if (isValidLogin($username, $password)) {
    echo json_encode([
        'success' => true,
        'username' => $username,
    ]);
    exit;
}

http_response_code(401);
echo json_encode(['success' => false, 'message' => 'The username or password is incorrect.']);