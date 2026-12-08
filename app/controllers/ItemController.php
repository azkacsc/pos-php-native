<?php
include __DIR__ . "/../config/database.php";

if (isset($_POST['tambah'])) {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "INSERT INTO items (item_name, price, quantity) VALUES ('$item_name', '$price', '$quantity')");
    header("Location: ../../index.php?page=items");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_item'];
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "UPDATE items SET item_name='$item_name', price='$price', quantity='$quantity' WHERE id_item='$id'");
    header("Location: ../../index.php?page=items");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM items WHERE id_item='$id'");
    header("Location: ../../index.php?page=items");
    exit;
}
?>
