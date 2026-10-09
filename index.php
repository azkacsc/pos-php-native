<?php
// Router sederhana menggunakan GET parameter
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'items':
        include 'app/pages/items.php';
        break;
    case 'employees':
        include 'app/pages/employees.php';
        break;
    case 'transactions':
        include 'app/pages/transactions.php';
        break;
    default:
        include 'app/pages/home.php';
        break;
}
?>
