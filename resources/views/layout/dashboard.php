<?php

if (!isset($page)) {
    $page = $_GET['page'] ?? 'items';
}
$activePage = $activePage ?? $page;
$pageTitle = $pageTitle ?? ([
    'items' => 'Data Items',
    'employees' => 'Data Employees',
    'transactions' => 'Data Transactions',
][$page] ?? 'Data Items');

$docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$appRoot = str_replace('\\', '/', dirname(__DIR__, 3));
$base = str_replace($docRoot, '', $appRoot);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="<?= $base ?>/resources/css/dashboard.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">Dashboard</div>
            <nav class="nav-menu">
                <a href="<?= $base ?>/index.php?page=items" class="nav-item <?= $activePage === 'items' ? 'active' : '' ?>">Items</a>
                <a href="<?= $base ?>/index.php?page=employees" class="nav-item <?= $activePage === 'employees' ? 'active' : '' ?>">Employees</a>
                <a href="<?= $base ?>/index.php?page=transactions" class="nav-item <?= $activePage === 'transactions' ? 'active' : '' ?>">Transactions</a>
            </nav>
        </aside>
        <main class="main-panel">
            <header class="topbar">
                <h1><?= $pageTitle ?></h1>
            </header>
            <section class="content-area">
                <?php
                if ($page === 'employees') include __DIR__ . "/../employees.php";
                elseif ($page === 'transactions') include __DIR__ . "/../transactions.php";
                else include __DIR__ . "/../items.php";
                ?>
            </section>
        </main>
    </div>
</body>
</html>
