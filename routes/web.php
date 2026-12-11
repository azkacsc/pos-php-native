<?php
$page = $_GET['page'] ?? 'items';
if (!in_array($page, ['items','employees','transactions'])) $page = 'items';
$activePage = $page;
$pageTitle = [
    'items' => 'Data Items',
    'employees' => 'Data Employees',
    'transactions' => 'Data Transactions',
][$page];
include __DIR__ . '/../resources/views/layout/dashboard.php';