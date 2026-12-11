<?php
include __DIR__ . "/../config/database.php";

if (isset($_POST['tambah'])) {
    $id_transaction = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $qty = $_POST['qty'];
    $nip = $_POST['nip'];
    $price = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT price FROM items WHERE id_item='$id_item'"))['price'];
    $total_price = $price * $qty;
    mysqli_query($koneksi, "INSERT INTO transactions (id_transaction, id_item, price, qty, total_price, nip) VALUES ('$id_transaction', '$id_item', '$price', '$qty', '$total_price', '$nip')");
    header("Location: ../../index.php?page=transactions");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $qty = $_POST['qty'];
    $nip = $_POST['nip'];
    $price = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT price FROM items WHERE id_item='$id_item'"))['price'];
    $total_price = $price * $qty;
    mysqli_query($koneksi, "UPDATE transactions SET id_item='$id_item', price='$price', qty='$qty', total_price='$total_price', nip='$nip' WHERE id_transaction='$id'");
    header("Location: ../../index.php?page=transactions");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM transactions WHERE id_transaction='$id'");
    header("Location: ../../index.php?page=transactions");
    exit;
}
?>
