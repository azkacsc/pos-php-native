<!DOCTYPE html>
<html>
<head>
    <title><?= $pageTitle ?? 'Dashboard' ?></title>
    <link rel="stylesheet" href="../../resource/css/dashboard.css">
</head>
<body>
    <div class="app-shell">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="brand">Dashboard</div>
            <nav class="nav-menu">
                <a href="items.php" class="nav-item <?= $activePage === 'items' ? 'active' : '' ?>">Items</a>
                <a href="employees.php" class="nav-item <?= $activePage === 'employees' ? 'active' : '' ?>">Employees</a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-panel">
            <header class="topbar">
                <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
            </header>
            <section class="content-area">
                <?= $content ?>
            </section>
        </main>
    </div>
</body>
</html>
