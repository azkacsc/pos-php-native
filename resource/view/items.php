<?php
include dirname(__DIR__, 2) . "/koneksi.php";

if (isset($_POST['tambah'])) {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "INSERT INTO items (item_name, price, quantity) VALUES ('$item_name', '$price', '$quantity')");
    header("location: items.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id_item'];
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    mysqli_query($koneksi, "UPDATE items SET item_name='$item_name', price='$price', quantity='$quantity' WHERE id_item='$id'");
    header("location: items.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM items WHERE id_item='$id'");
    header("location: items.php");
    exit();
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result_edit = mysqli_query($koneksi, "SELECT * FROM items WHERE id_item='$id'");
    $edit_data = mysqli_fetch_assoc($result_edit);
}

$pageTitle = 'Data Items';
$activePage = 'items';

ob_start();
?>
<h2>Form Input Item</h2>
<form method="POST" class="crud-form">
    <?php if ($edit_data): ?>
        <input type="hidden" name="id_item" value="<?php echo $edit_data['id_item']; ?>">
    <?php endif; ?>
    <label class="form-field">Item Name
        <input type="text" name="item_name" value="<?php echo $edit_data['item_name'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Price
        <input type="number" name="price" value="<?php echo $edit_data['price'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Stock (Quantity)
        <input type="number" name="quantity" value="<?php echo $edit_data['quantity'] ?? ''; ?>" required>
    </label>
    <div class="form-actions">
        <?php if ($edit_data): ?>
            <button type="submit" name="update" class="settings-button">Update</button>
            <a href="items.php" class="settings-button" style="text-decoration:none; text-align:center; line-height:36px;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="settings-button">Tambah</button>
        <?php endif; ?>
    </div>
</form>

<h2>Tabel Daftar Items</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Item</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM items ORDER BY id_item DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $row['id_item'] . "</td>";
                echo "<td>" . $row['item_name'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td>" . $row['quantity'] . "</td>";
                echo "<td>
                    <a href='items.php?edit=" . $row['id_item'] . "' class='settings-button'>Edit</a>
                    <a href='items.php?hapus=" . $row['id_item'] . "' class='settings-button button-danger' style='text-decoration:none;' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data item.</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout/dashboard.php';
?>
