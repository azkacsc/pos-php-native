<?php
require_once __DIR__ . '/app/functions.php';
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
	exit;
}

$connection = require __DIR__ . '/app/config/database.php';
$resource = $_POST['resource'] ?? '';
$action = $_POST['action'] ?? '';

try {
	handleCrudRequest($connection, $resource, $action, $_POST);
	echo json_encode(['success' => true]);
} catch (InvalidArgumentException $error) {
	http_response_code(400);
	echo json_encode(['success' => false, 'message' => $error->getMessage()]);
} catch (mysqli_sql_exception $error) {
	error_log($error->getMessage());
	http_response_code($error->getCode() === 1062 ? 409 : 500);
		$message = $error->getCode() === 1062
			? ($resource === 'transactions' ? 'This transaction ID already exists.' : 'This record already exists.')
			: 'Could not save the record.';
	echo json_encode(['success' => false, 'message' => $message]);
} finally {
	mysqli_close($connection);
}
