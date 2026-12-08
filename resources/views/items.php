<?php
include __DIR__ . "/../../app/config/database.php";

$item_edit = null;

if (isset($_GET['update']) && $page === 'items') {
    $id = $_GET['update'];
    $res = mysqli_query($koneksi, "SELECT * FROM items WHERE id_item='$id'");
    $item_edit = mysqli_fetch_assoc($res);
}
?>

<h2>Form Input Item</h2>
<form method="POST" action="/azka/app/controllers/ItemController.php" class="crud-form">
    <?php if ($item_edit): ?>
        <input type="hidden" name="id_item" value="<?php echo $item_edit['id_item']; ?>">
    <?php endif; ?>
    <label class="form-field">Item Name
        <input type="text" name="item_name" value="<?php echo $item_edit['item_name'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Price
        <input type="number" name="price" value="<?php echo $item_edit['price'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Stock
        <input type="number" name="quantity" value="<?php echo $item_edit['quantity'] ?? ''; ?>" required>
    </label>
    <div class="form-actions">
        <?php if ($item_edit): ?>
            <button type="submit" name="update" class="settings-button">Update</button>
            <a href="<?= $base ?>/index.php?page=items" class="settings-button" style="text-decoration:none;text-align:center;line-height:36px">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="settings-button">Tambah</button>
        <?php endif; ?>
    </div>
</form>

<h2>Daftar Items</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr><th>ID</th><th>Nama Item</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM items ORDER BY id_item DESC");
        if (mysqli_num_rows($q) > 0) {
            while ($row = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
            <td><?php echo $row['id_item']; ?></td>
            <td><?php echo $row['item_name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
                <a href="<?= $base ?>/index.php?page=items&update=<?php echo $row['id_item']; ?>" class="settings-button">Edit</a>
                <a href="<?= $base ?>/app/controllers/ItemController.php?hapus=<?php echo $row['id_item']; ?>" class="settings-button button-danger" style="text-decoration:none" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr><td colspan="5">Belum ada data</td></tr>
        <?php } ?>
    </tbody>
</table>
</div>
