<?php
include __DIR__ . "/../config/database.php";

// price diambil dari master item, dan stok item ikut bergerak:
// berkurang saat transaksi dibuat, kembali saat transaksi diubah atau dihapus.
if (isset($_POST['tambah'])) {
    $id_transaction = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $qty = $_POST['qty'];
    $nip = $_POST['nip'];
    $item = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT price, quantity FROM items WHERE id_item='$id_item'"));
    if (!$item || $item['quantity'] < $qty) {
        header("Location: ../../index.php?page=transactions&pesan=stok");
        exit;
    }
    $price = $item['price'];
    $total_price = $price * $qty;
    mysqli_query($koneksi, "INSERT INTO transactions (id_transaction, id_item, price, qty, total_price, nip) VALUES ('$id_transaction', '$id_item', '$price', '$qty', '$total_price', '$nip')");
    mysqli_query($koneksi, "UPDATE items SET quantity = quantity - $qty WHERE id_item='$id_item'");
    header("Location: ../../index.php?page=transactions");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $qty = $_POST['qty'];
    $nip = $_POST['nip'];
    $lama = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_item, qty FROM transactions WHERE id_transaction='$id'"));
    $item = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT price, quantity FROM items WHERE id_item='$id_item'"));
    if (!$lama) {
        header("Location: ../../index.php?page=transactions");
        exit;
    }
    
    $tersedia = $item['quantity'] + ($lama['id_item'] == $id_item ? $lama['qty'] : 0);
    if (!$item || $tersedia < $qty) {
        header("Location: ../../index.php?page=transactions&pesan=stok");
        exit;
    }
    $price = $item['price'];
    $total_price = $price * $qty;
    mysqli_query($koneksi, "UPDATE items SET quantity = quantity + {$lama['qty']} WHERE id_item='{$lama['id_item']}'");
    mysqli_query($koneksi, "UPDATE transactions SET id_item='$id_item', price='$price', qty='$qty', total_price='$total_price', nip='$nip' WHERE id_transaction='$id'");
    mysqli_query($koneksi, "UPDATE items SET quantity = quantity - $qty WHERE id_item='$id_item'");
    header("Location: ../../index.php?page=transactions");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $lama = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_item, qty FROM transactions WHERE id_transaction='$id'"));
    if ($lama) {
        mysqli_query($koneksi, "UPDATE items SET quantity = quantity + {$lama['qty']} WHERE id_item='{$lama['id_item']}'");
        mysqli_query($koneksi, "DELETE FROM transactions WHERE id_transaction='$id'");
    }
    header("Location: ../../index.php?page=transactions");
    exit;
}

// --- data untuk view ---
$trx_edit = null;
if (isset($_GET['update'])) {
    $id = $_GET['update'];
    $trx_edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transactions WHERE id_transaction='$id'"));
}

$items = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id_item, item_name, price, quantity FROM items ORDER BY item_name"), MYSQLI_ASSOC);

$employees = mysqli_fetch_all(mysqli_query($koneksi, "SELECT nip, name FROM employees ORDER BY name"), MYSQLI_ASSOC);

$transactions = mysqli_fetch_all(mysqli_query($koneksi, "SELECT t.*, i.item_name, e.name AS employee_name
                                                         FROM transactions t
                                                         JOIN items i ON i.id_item = t.id_item
                                                         JOIN employees e ON e.nip = t.nip
                                                         ORDER BY t.id_transaction DESC"), MYSQLI_ASSOC);
?>
