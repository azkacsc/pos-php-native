<?php
// Router sederhana untuk project ini
// Menangani routing berdasarkan parameter 'page' di URL

$page = $_GET['page'] ?? 'home'; // Default ke home jika tidak ada parameter

// Tentukan file mana yang harus dimuat
switch ($page) {
    case 'items':
        $file = 'app/pages/items.php';
        break;
    case 'employees':
        $file = 'app/pages/employees.php';
        break;
    case 'transactions':
        $file = 'app/pages/transactions.php';
        break;
    default:
        $file = 'app/pages/home.php';
        break;
}

// Muat file yang sesuai
if (file_exists($file)) {
    include $file;
} else {
    echo "<h2>404 - Page Not Found</h2>";
    echo "<p>Halaman yang Anda cari tidak ditemukan.</p>";
    echo "<a href='index.php?page=home'>Kembali ke Home</a>";
}
?>
