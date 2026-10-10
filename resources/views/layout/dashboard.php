<?php
include "../../../app/config/database.php";

// tentukan halaman
$page = $_GET['page'] ?? 'items';
if (!in_array($page, ['items', 'employees'])) $page = 'items';

$activePage = $page;
$pageTitle = $page === 'employees' ? 'Data Employees' : 'Data Items';

// CONTROLLER LOGIC: ambil data untuk mode update (GET)
// ini pindahan dari items.php / employees.php biar view bersih
$item_edit = null;
$emp_edit = null;

if (isset($_GET['update']) && $page === 'items') {
    $id = $_GET['update'];
    $res = mysqli_query($koneksi, "SELECT * FROM items WHERE id_item='$id'");
    $item_edit = mysqli_fetch_assoc($res);
}

if (isset($_GET['update']) && $page === 'employees') {
    $id = $_GET['update'];
    $res = mysqli_query($koneksi, "SELECT * FROM employees WHERE nip='$id'");
    $emp_edit = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="../../css/dashboard.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">Dashboard</div>
            <nav class="nav-menu">
                <a href="dashboard.php?page=items" class="nav-item <?= $activePage === 'items' ? 'active' : '' ?>">Items</a>
                <a href="dashboard.php?page=employees" class="nav-item <?= $activePage === 'employees' ? 'active' : '' ?>">Employees</a>
            </nav>
        </aside>
        <main class="main-panel">
            <header class="topbar">
                <h1><?= $pageTitle ?></h1>
            </header>
            <section class="content-area">
                <?php
                if ($page === 'employees') include "../employees.php";
                else include "../items.php";
                ?>
            </section>
        </main>
    </div>
</body>
</html>
