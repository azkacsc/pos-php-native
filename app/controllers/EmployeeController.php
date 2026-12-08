<?php
include __DIR__ . "/../config/database.php";

if (isset($_POST['tambah'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    mysqli_query($koneksi, "INSERT INTO employees (name, address, username, password) VALUES ('$name', '$address', '$username', '$password')");
    header("Location: ../../index.php?page=employees");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['nip'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (!empty($password)) {
        mysqli_query($koneksi, "UPDATE employees SET name='$name', address='$address', username='$username', password='$password' WHERE nip='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE employees SET name='$name', address='$address', username='$username' WHERE nip='$id'");
    }
    header("Location: ../../index.php?page=employees");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM employees WHERE nip='$id'");
    header("Location: ../../index.php?page=employees");
    exit;
}
?>
