<h2>Employees</h2>

<form class="crud-form" data-resource="employees">
    <input type="hidden" name="id">
    <label class="form-field">Name
        <input type="text" name="name" maxlength="100" required>
    </label>
    <label class="form-field">Address
        <input type="text" name="addres" maxlength="255" required>
    </label>
    <label class="form-field">Username
        <input type="text" name="username" maxlength="50" required>
    </label>
    <label class="form-field">Password
        <input type="password" name="password" minlength="3" required>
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
          <th>Password</th>
          <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $connection = require __DIR__ . '/../config/database.php';

      $result = mysqli_query($connection, "SELECT * FROM employees");

      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr data-id='" . htmlspecialchars($row['nip']) . "' data-name='" . htmlspecialchars($row['name'], ENT_QUOTES) . "' data-addrees='" . htmlspecialchars($row['addrees'], ENT_QUOTES) . "' data-username='" . htmlspecialchars($row['username'], ENT_QUOTES) . "' data-password='" . htmlspecialchars($row['password'], ENT_QUOTES) . "'>";
              echo "<td>" . htmlspecialchars($row['nip']) . "</td>";
              echo "<td>" . htmlspecialchars($row['name']) . "</td>";
              echo "<td>" . htmlspecialchars($row['addrees']) . "</td>";
              echo "<td>" . htmlspecialchars($row['username']) . "</td>";
              echo "<td>" . htmlspecialchars($row['password']) . "</td>";
              echo "<td><button type='button' class='settings-button' data-edit-row>Edit</button> <button type='button' class='settings-button button-danger' data-delete-id='" . htmlspecialchars($row['nip']) . "'>Delete</button></td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='6'>No employees found</td></tr>";
      }

      if ($connection) mysqli_close($connection);
      ?>
    </tbody>
</table>
</div>