<?php
include __DIR__ . "/../../app/config/database.php";

$emp_edit = null;

if (isset($_GET['update']) && $page === 'employees') {
    $id = $_GET['update'];
    $res = mysqli_query($koneksi, "SELECT * FROM employees WHERE nip='$id'");
    $emp_edit = mysqli_fetch_assoc($res);
}
?>

<h2>Form Input Employee</h2>
<form method="POST" action="/azka/app/controllers/EmployeeController.php" class="crud-form">
    <?php if ($emp_edit): ?>
        <input type="hidden" name="nip" value="<?php echo $emp_edit['nip']; ?>">
    <?php endif; ?>
    <label class="form-field">Name
        <input type="text" name="name" value="<?php echo $emp_edit['name'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Address
        <input type="text" name="address" value="<?php echo $emp_edit['address'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Username
        <input type="text" name="username" value="<?php echo $emp_edit['username'] ?? ''; ?>" required>
    </label>
    <label class="form-field">Password <?php echo $emp_edit ? '(Kosongkan jika tidak diubah)' : ''; ?>
        <input type="password" name="password" <?php echo $emp_edit ? '' : 'required'; ?>>
    </label>
    <div class="form-actions">
        <?php if ($emp_edit): ?>
            <button type="submit" name="update" class="settings-button">Update</button>
            <a href="<?= $base ?>/index.php?page=employees" class="settings-button" style="text-decoration:none;text-align:center;line-height:36px">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="settings-button">Tambah</button>
        <?php endif; ?>
    </div>
</form>

<h2>Daftar Employees</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr><th>NIP</th><th>Nama</th><th>Alamat</th><th>Username</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM employees ORDER BY nip DESC");
        if (mysqli_num_rows($q) > 0) {
            while ($row = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
            <td><?php echo $row['nip']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td>
                <a href="<?= $base ?>/index.php?page=employees&update=<?php echo $row['nip']; ?>" class="settings-button">Edit</a>
                <a href="<?= $base ?>/app/controllers/EmployeeController.php?hapus=<?php echo $row['nip']; ?>" class="settings-button button-danger" style="text-decoration:none" onclick="return confirm('Hapus?')">Hapus</a>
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
