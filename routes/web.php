<?php
$page = $_GET['page'] ?? 'items';
if (!in_array($page, ['items','employees'])) $page = 'items';
$activePage = $page;
$pageTitle = $page === 'employees' ? 'Data Employees' : 'Data Items';
include __DIR__ . '/../resources/views/layout/dashboard.php';