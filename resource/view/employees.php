<?php
include dirname(__DIR__, 2) . "/koneksi.php";

if (isset($_POST['tambah'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    mysqli_query($koneksi, "INSERT INTO employees (name, address, username, password) VALUES ('$name', '$address', '$username', '$password')");
    header("location: employees.php");
    exit();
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
    header("location: employees.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM employees WHERE nip='$id'");
    header("location: employees.php");
    exit();
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result_edit = mysqli_query($koneksi, "SELECT * FROM employees WHERE nip='$id'");
    $edit_data = mysqli_fetch_assoc($result_edit);
}

$pageTitle = 'Data Employees';
$activePage = 'employees';

ob_start();
?>
<h2>Form Input Employee</h2>
<form method="POST" class="crud-form">
    <?php if ($edit_data): ?>
        <input type="hidden" name="nip" value="<?php echo $edit_data['nip']; ?>">
    <?php endif; ?>
    <label class="form-field">Name
        <input type="text" name="name" value="<?php echo $edit_data['name'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Address
        <input type="text" name="address" value="<?php echo $edit_data['address'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Username
        <input type="text" name="username" value="<?php echo $edit_data['username'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Password <?php echo $edit_data ? '(Kosongkan jika tidak diubah)' : ''; ?>
        <input type="password" name="password" <?php echo $edit_data ? '' : 'required'; ?>>
    </label>
    <div class="form-actions">
        <?php if ($edit_data): ?>
            <button type="submit" name="update" class="settings-button">Update</button>
            <a href="employees.php" class="settings-button" style="text-decoration:none; text-align:center; line-height:36px;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="settings-button">Tambah</button>
        <?php endif; ?>
    </div>
</form>

<h2>Tabel Daftar Employees</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM employees ORDER BY nip DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $row['nip'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['address'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>
                    <a href='employees.php?edit=" . $row['nip'] . "' class='settings-button'>Edit</a>
                    <a href='employees.php?hapus=" . $row['nip'] . "' class='settings-button button-danger' style='text-decoration:none;' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data employee.</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout/dashboard.php';
?>
