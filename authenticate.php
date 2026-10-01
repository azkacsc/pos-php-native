<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

function isValidLogin(string $username, string $password): bool
{
    $users = [
        'admin' => '123',
        'user1' => 'password1',
    ];

    return isset($users[$username]) && hash_equals($users[$username], $password);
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