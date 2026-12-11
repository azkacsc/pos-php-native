<?php
include __DIR__ . "/../../app/config/database.php";

$trx_edit = null;

if (isset($_GET['update']) && $page === 'transactions') {
    $id = $_GET['update'];
    $res = mysqli_query($koneksi, "SELECT * FROM transactions WHERE id_transaction='$id'");
    $trx_edit = mysqli_fetch_assoc($res);
}
?>

<h2>Form Input Transaction</h2>
<p>Harga dan total dihitung otomatis dari price master item.</p>
<form method="POST" action="/azka/app/controllers/TransactionController.php" class="crud-form">
    <?php if ($trx_edit): ?>
        <input type="hidden" name="id_transaction" value="<?php echo $trx_edit['id_transaction']; ?>">
    <?php endif; ?>
    <label class="form-field">ID Transaksi
        <input type="text" name="id_transaction" maxlength="10" value="<?php echo $trx_edit['id_transaction'] ?? ''; ?>" <?php echo $trx_edit ? 'disabled' : ''; ?> required>
    </label>
    <label class="form-field">Item
        <select name="id_item" required>
            <option value="">-- pilih item --</option>
            <?php
            $q_items = mysqli_query($koneksi, "SELECT id_item, item_name, price FROM items ORDER BY item_name");
            while ($it = mysqli_fetch_assoc($q_items)) {
            ?>
            <option value="<?php echo $it['id_item']; ?>" <?php echo (($trx_edit['id_item'] ?? '') == $it['id_item']) ? 'selected' : ''; ?>>
                <?php echo $it['item_name']; ?> - Rp <?php echo number_format($it['price'], 0, ',', '.'); ?>
            </option>
            <?php } ?>
        </select>
    </label>
    <label class="form-field">Qty
        <input type="number" name="qty" min="1" value="<?php echo $trx_edit['qty'] ?? 1; ?>" required>
    </label>
    <label class="form-field">Pegawai
        <select name="nip" required>
            <option value="">-- pilih pegawai --</option>
            <?php
            $q_emp = mysqli_query($koneksi, "SELECT nip, name FROM employees ORDER BY name");
            while ($em = mysqli_fetch_assoc($q_emp)) {
            ?>
            <option value="<?php echo $em['nip']; ?>" <?php echo (($trx_edit['nip'] ?? '') == $em['nip']) ? 'selected' : ''; ?>>
                <?php echo $em['name']; ?>
            </option>
            <?php } ?>
        </select>
    </label>
    <div class="form-actions">
        <?php if ($trx_edit): ?>
            <button type="submit" name="update" class="settings-button">Update</button>
            <a href="<?= $base ?>/index.php?page=transactions" class="settings-button" style="text-decoration:none;text-align:center;line-height:36px">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="settings-button">Tambah</button>
        <?php endif; ?>
    </div>
</form>

<h2>Daftar Transactions</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr><th>ID Transaksi</th><th>Item</th><th>Pegawai</th><th>Harga</th><th>Qty</th><th>Total</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php
        $q = mysqli_query($koneksi, "SELECT t.*, i.item_name, e.name AS employee_name
                                     FROM transactions t
                                     JOIN items i ON i.id_item = t.id_item
                                     JOIN employees e ON e.nip = t.nip
                                     ORDER BY t.id_transaction DESC");
        if (mysqli_num_rows($q) > 0) {
            while ($row = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
            <td><?php echo $row['id_transaction']; ?></td>
            <td><?php echo $row['item_name']; ?></td>
            <td><?php echo $row['employee_name']; ?></td>
            <td>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
            <td><?php echo $row['qty']; ?></td>
            <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
            <td>
                <a href="<?= $base ?>/index.php?page=transactions&update=<?php echo $row['id_transaction']; ?>" class="settings-button">Edit</a>
                <a href="<?= $base ?>/app/controllers/TransactionController.php?hapus=<?php echo $row['id_transaction']; ?>" class="settings-button button-danger" style="text-decoration:none" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr><td colspan="7">Belum ada data</td></tr>
        <?php } ?>
    </tbody>
</table>
</div>
