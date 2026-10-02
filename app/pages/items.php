<?php
require_once __DIR__ . '/../functions.php';
$connection = require __DIR__ . '/../config/database.php';
$items = getItems($connection);
mysqli_close($connection);
?>

<h2>Items</h2>

<form class="crud-form" data-resource="items">
    <input type="hidden" name="id">
    <label class="form-field">Item name
        <input type="text" name="item_name" maxlength="60" required>
    </label>
    <label class="form-field">Price
        <input type="number" name="price" min="0" step="1" required>
    </label>
    <label class="form-field">Stock
        <input type="number" name="quantity" min="0" step="1" required>
    </label>
    <div class="form-actions">
        <button type="submit" class="settings-button" data-submit-label>Add item</button>
        <button type="button" class="settings-button" data-cancel-edit hidden>Cancel</button>
    </div>
    <p class="crud-message" aria-live="polite"></p>
</form>

<div class="table-wrap">
<table>
  <thead>
      <tr>
          <th>Item ID</th>
          <th>Item Name</th>
          <th>Item Price</th>
          <th>Item Stock</th>
          <th>Actions</th>
      </tr>
    </thead>
    <tbody>
            <?php if ($items): ?>
                <?php foreach ($items as $item): ?>
                    <tr
                        data-id="<?= htmlspecialchars((string) $item['id_item'], ENT_QUOTES, 'UTF-8') ?>"
                        data-name="<?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-price="<?= htmlspecialchars((string) $item['price'], ENT_QUOTES, 'UTF-8') ?>"
                        data-quantity="<?= htmlspecialchars((string) $item['quantity'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <td><?= htmlspecialchars((string) $item['id_item'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $item['price'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $item['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <button type="button" class="settings-button" data-edit-row>Edit</button>
                            <button type="button" class="settings-button button-danger" data-delete-id="<?= htmlspecialchars((string) $item['id_item'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No items found</td></tr>
            <?php endif; ?>
    </tbody>
</table>
</div>