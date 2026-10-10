<?php
include "../config/database.php";

if (isset($_POST['tambah'])) {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "INSERT INTO items (item_name, price, quantity) VALUES ('$item_name', '$price', '$quantity')");
    header("Location: ../../resources/views/layout/dashboard.php?page=items");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_item'];
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "UPDATE items SET item_name='$item_name', price='$price', quantity='$quantity' WHERE id_item='$id'");
    header("Location: ../../resources/views/layout/dashboard.php?page=items");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM items WHERE id_item='$id'");
    header("Location: ../../resources/views/layout/dashboard.php?page=items");
    exit;
}
?>
