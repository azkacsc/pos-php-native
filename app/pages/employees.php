<?php
require_once __DIR__ . '/../functions.php';
$connection = require __DIR__ . '/../config/database.php';
$employees = getEmployees($connection);
mysqli_close($connection);
?>

<h2>Employees</h2>

<form class="crud-form" data-resource="employees">
    <input type="hidden" name="id">
    <label class="form-field">Name
        <input type="text" name="name" maxlength="100" required>
    </label>
    <label class="form-field">Address
        <input type="text" name="address" maxlength="250" required>
    </label>
    <label class="form-field">Username
        <input type="text" name="username" maxlength="60" required>
    </label>
    <label class="form-field">Password
        <input type="password" name="password" maxlength="60" minlength="3" required>
    </label>
    <div class="form-actions">
        <button type="submit" class="settings-button" data-submit-label>Add employee</button>
        <button type="button" class="settings-button" data-cancel-edit hidden>Cancel</button>
    </div>
    <p class="crud-message" aria-live="polite"></p>
</form>

<div class="table-wrap">
<table>
  <thead>
      <tr>
          <th>NIP</th>
          <th>Name</th>
          <th>Address</th>
          <th>Username</th>
          <th>Actions</th>
      </tr>
    </thead>
    <tbody>
            <?php if ($employees): ?>
                <?php foreach ($employees as $employee): ?>
                    <tr
                        data-id="<?= htmlspecialchars((string) $employee['nip'], ENT_QUOTES, 'UTF-8') ?>"
                        data-name="<?= htmlspecialchars($employee['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-address="<?= htmlspecialchars($employee['address'], ENT_QUOTES, 'UTF-8') ?>"
                        data-username="<?= htmlspecialchars($employee['username'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <td><?= htmlspecialchars((string) $employee['nip'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($employee['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($employee['address'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($employee['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <button type="button" class="settings-button" data-edit-row>Edit</button>
                            <button type="button" class="settings-button button-danger" data-delete-id="<?= htmlspecialchars((string) $employee['nip'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No employees found</td></tr>
            <?php endif; ?>
    </tbody>
</table>
</div>