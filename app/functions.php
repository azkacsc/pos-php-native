<?php

function isValidLogin(string $username, string $password): bool
{
    $users = [
        'admin' => '123',
        'user1' => 'password1',
    ];

    return isset($users[$username]) && hash_equals($users[$username], $password);
}

function getItems(mysqli $connection): array
{
    $result = mysqli_query($connection, 'SELECT id_item, item_name, price, quantity FROM items ORDER BY id_item DESC');
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getEmployees(mysqli $connection): array
{
    $result = mysqli_query($connection, 'SELECT nip, name, address, username FROM employees ORDER BY nip DESC');
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function requireText(array $data, string $field): string
{
    $value = trim($data[$field] ?? '');
    if ($value === '') {
        throw new InvalidArgumentException(ucfirst($field) . ' is required.');
    }

    return $value;
}

function requireNumber(array $data, string $field): int
{
    $value = filter_var($data[$field] ?? null, FILTER_VALIDATE_INT);
    if ($value === false || $value < 0) {
        throw new InvalidArgumentException(ucfirst($field) . ' must be a whole number of zero or more.');
    }

    return $value;
}

function requireId(array $data): int
{
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        throw new InvalidArgumentException('A valid record ID is required.');
    }

    return $id;
}

function addItem(mysqli $connection, array $data): void
{
    $name = requireText($data, 'item_name');
    $price = requireNumber($data, 'price');
    $quantity = requireNumber($data, 'quantity');
    $statement = mysqli_prepare($connection, 'INSERT INTO items (item_name, price, quantity) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($statement, 'sii', $name, $price, $quantity);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function updateItem(mysqli $connection, array $data): void
{
    $id = requireId($data);
    $name = requireText($data, 'item_name');
    $price = requireNumber($data, 'price');
    $quantity = requireNumber($data, 'quantity');
    $statement = mysqli_prepare($connection, 'UPDATE items SET item_name = ?, price = ?, quantity = ? WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'siii', $name, $price, $quantity, $id);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function deleteItem(mysqli $connection, array $data): void
{
    $id = requireId($data);
    $statement = mysqli_prepare($connection, 'DELETE FROM items WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'i', $id);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function addEmployee(mysqli $connection, array $data): void
{
    $name = requireText($data, 'name');
    $address = requireText($data, 'address');
    $username = requireText($data, 'username');
    $password = requireText($data, 'password');
    $statement = mysqli_prepare($connection, 'INSERT INTO employees (name, address, username, password) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($statement, 'ssss', $name, $address, $username, $password);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function updateEmployee(mysqli $connection, array $data): void
{
    $id = requireId($data);
    $name = requireText($data, 'name');
    $address = requireText($data, 'address');
    $username = requireText($data, 'username');
    $password = trim($data['password'] ?? '');

    if ($password === '') {
        $statement = mysqli_prepare($connection, 'UPDATE employees SET name = ?, addrees = ?, username = ? WHERE nip = ?');
        mysqli_stmt_bind_param($statement, 'sssi', $name, $address, $username, $id);
    } else {
        $statement = mysqli_prepare($connection, 'UPDATE employees SET name = ?, addrees = ?, username = ?, password = ? WHERE nip = ?');
        mysqli_stmt_bind_param($statement, 'ssssi', $name, $address, $username, $password, $id);
    }

    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function deleteEmployee(mysqli $connection, array $data): void
{
    $id = requireId($data);
    $statement = mysqli_prepare($connection, 'DELETE FROM employees WHERE nip = ?');
    mysqli_stmt_bind_param($statement, 'i', $id);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function addTransaction(mysqli $connection, array $data): void
{
    $id = requireText($data, 'id_transaction');
    $itemId = requireText($data, 'id_item');
    $price = requireNumber($data, 'price');
    $quantity = requireNumber($data, 'qty');
    $totalPrice = requireNumber($data, 'total_price');
    $nip = requireText($data, 'nip');

    if (strlen($id) > 10 || strlen($itemId) > 10 || strlen($nip) > 10) {
        throw new InvalidArgumentException('Transaction, item, and employee IDs must be 10 characters or fewer.');
    }

    $statement = mysqli_prepare($connection, 'INSERT INTO transactions (id_transaction, id_item, price, qty, total_price, nip) VALUES (?, ?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($statement, 'ssiiis', $id, $itemId, $price, $quantity, $totalPrice, $nip);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function updateTransaction(mysqli $connection, array $data): void
{
    $id = requireText($data, 'id');
    $itemId = requireText($data, 'id_item');
    $price = requireNumber($data, 'price');
    $quantity = requireNumber($data, 'qty');
    $totalPrice = requireNumber($data, 'total_price');
    $nip = requireText($data, 'nip');

    if (strlen($id) > 10 || strlen($itemId) > 10 || strlen($nip) > 10) {
        throw new InvalidArgumentException('Transaction, item, and employee IDs must be 10 characters or fewer.');
    }

    $statement = mysqli_prepare($connection, 'UPDATE transactions SET id_item = ?, price = ?, qty = ?, total_price = ?, nip = ? WHERE id_transaction = ?');
    mysqli_stmt_bind_param($statement, 'siiiss', $itemId, $price, $quantity, $totalPrice, $nip, $id);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function deleteTransaction(mysqli $connection, array $data): void
{
    $id = requireText($data, 'id');
    $statement = mysqli_prepare($connection, 'DELETE FROM transactions WHERE id_transaction = ?');
    mysqli_stmt_bind_param($statement, 's', $id);
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function handleCrudRequest(mysqli $connection, string $resource, string $action, array $data): void
{
    if ($resource === 'items') {
        if ($action === 'create') addItem($connection, $data);
        elseif ($action === 'update') updateItem($connection, $data);
        elseif ($action === 'delete') deleteItem($connection, $data);
        else throw new InvalidArgumentException('Unsupported item action.');
        return;
    }

    if ($resource === 'employees') {
        if ($action === 'create') addEmployee($connection, $data);
        elseif ($action === 'update') updateEmployee($connection, $data);
        elseif ($action === 'delete') deleteEmployee($connection, $data);
        else throw new InvalidArgumentException('Unsupported employee action.');
        return;
    }

    if ($resource === 'transactions') {
        if ($action === 'create') addTransaction($connection, $data);
        elseif ($action === 'update') updateTransaction($connection, $data);
        elseif ($action === 'delete') deleteTransaction($connection, $data);
        else throw new InvalidArgumentException('Unsupported transaction action.');
        return;
    }

    throw new InvalidArgumentException('Unsupported resource.');
}