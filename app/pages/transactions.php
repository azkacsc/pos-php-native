<?php
require_once __DIR__ . '/../functions.php';
$connection = require __DIR__ . '/../config/database.php';
$result = mysqli_query(
    $connection,
    'SELECT id_transaction, id_item, price, qty, total_price, nip FROM transactions ORDER BY id_transaction DESC'
);
$transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_close($connection);
?>

<h2>Transactions</h2>

<form class="crud-form" data-resource="transactions">
    <input type="hidden" name="id">
    <label class="form-field">Transaction ID
        <input type="text" name="id_transaction" maxlength="10" required>
    </label>
    <label class="form-field">Item ID
        <input type="text" name="id_item" maxlength="10" required>
    </label>
    <label class="form-field">Price
        <input type="number" name="price" min="0" step="1" required>
    </label>
    <label class="form-field">Qty
        <input type="number" name="qty" min="0" step="1" required>
    </label>
    <label class="form-field">Total Price
        <input type="number" name="total_price" min="0" step="1" required>
    </label>
    <label class="form-field">NIP
        <input type="text" name="nip" maxlength="10" required>
    </label>
    <div class="form-actions">
        <button type="submit" class="settings-button" data-submit-label>Add transaction</button>
        <button type="button" class="settings-button" data-cancel-edit hidden>Cancel</button>
    </div>
    <p class="crud-message" aria-live="polite"></p>
</form>

<div class="table-wrap">
<table>
  <thead>
      <tr>
          <th>Transaction ID</th>
          <th>Item ID</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Total Price</th>
          <th>NIP</th>
          <th>Actions</th>
      </tr>
    </thead>
    <tbody>
            <?php if ($transactions): ?>
                <?php foreach ($transactions as $transaction): ?>
                    <tr
                        data-id="<?= htmlspecialchars($transaction['id_transaction'], ENT_QUOTES, 'UTF-8') ?>"
                        data-id-transaction="<?= htmlspecialchars($transaction['id_transaction'], ENT_QUOTES, 'UTF-8') ?>"
                        data-id-item="<?= htmlspecialchars($transaction['id_item'], ENT_QUOTES, 'UTF-8') ?>"
                        data-price="<?= htmlspecialchars((string) $transaction['price'], ENT_QUOTES, 'UTF-8') ?>"
                        data-qty="<?= htmlspecialchars((string) $transaction['qty'], ENT_QUOTES, 'UTF-8') ?>"
                        data-total-price="<?= htmlspecialchars((string) $transaction['total_price'], ENT_QUOTES, 'UTF-8') ?>"
                        data-nip="<?= htmlspecialchars($transaction['nip'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <td><?= htmlspecialchars($transaction['id_transaction'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($transaction['id_item'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $transaction['price'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $transaction['qty'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $transaction['total_price'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($transaction['nip'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <button type="button" class="settings-button" data-edit-row>Edit</button>
                            <button type="button" class="settings-button button-danger" data-delete-id="<?= htmlspecialchars($transaction['id_transaction'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">No transactions found</td></tr>
            <?php endif; ?>
    </tbody>
</table>
</div>