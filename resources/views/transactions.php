<?php include __DIR__ . "/../../app/controllers/TransactionController.php"; ?>

<h2>Form Input Transaction</h2>
<p>Harga dan total dihitung otomatis dari price master item.</p>
<?php if (isset($_GET['pesan'])): ?>
    <p class="crud-message">Stok item tidak cukup untuk qty yang diminta, transaksi tidak disimpan.</p>
<?php endif; ?>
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
            <?php foreach ($items as $it): ?>
            <option value="<?php echo $it['id_item']; ?>" <?php echo (($trx_edit['id_item'] ?? '') == $it['id_item']) ? 'selected' : ''; ?>>
                <?php echo $it['item_name']; ?> - Rp <?php echo number_format($it['price'], 0, ',', '.'); ?> (stok <?php echo $it['quantity']; ?>)
            </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="form-field">Qty
        <input type="number" name="qty" min="1" value="<?php echo $trx_edit['qty'] ?? 1; ?>" required>
    </label>
    <label class="form-field">Pegawai
        <select name="nip" required>
            <option value="">-- pilih pegawai --</option>
            <?php foreach ($employees as $em): ?>
            <option value="<?php echo $em['nip']; ?>" <?php echo (($trx_edit['nip'] ?? '') == $em['nip']) ? 'selected' : ''; ?>>
                <?php echo $em['name']; ?>
            </option>
            <?php endforeach; ?>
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
        <?php if ($transactions): ?>
            <?php foreach ($transactions as $row): ?>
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
            <?php endforeach; ?>
        <?php else: ?>
        <tr><td colspan="7">Belum ada data</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
