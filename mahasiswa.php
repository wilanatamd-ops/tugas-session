<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if (!in_array($role, ['admin', 'editor', 'viewer'])) {
    die("Role tidak valid.");
}

$bolehEdit = in_array($role, ['admin', 'editor']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$bolehEdit) {
        die("Akses ditolak. Viewer hanya boleh melihat data.");
    }

    $aksi = $_POST['aksi'];

    if ($aksi === 'tambah') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];

        $stmt = $db->conn->prepare(
            "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nim, $nama, $jurusan);
        $stmt->execute();
    }

    if ($aksi === 'edit') {
        $id = (int) $_POST['id'];
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];

        $stmt = $db->conn->prepare(
            "UPDATE mahasiswa SET nim=?, nama=?, jurusan=? WHERE id=?"
        );
        $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);
        $stmt->execute();
    }

    if ($aksi === 'hapus' && $role === 'admin') {
        $id = (int) $_POST['id'];

        $stmt = $db->conn->prepare(
            "DELETE FROM mahasiswa WHERE id=?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: mahasiswa.php");
    exit;
}

$result = $db->conn->query("SELECT * FROM mahasiswa");
?>

<h2>Data Mahasiswa</h2>

<p>Nama: <?= htmlspecialchars($_SESSION['username']) ?></p>
<p>Role: <?= htmlspecialchars($role) ?></p>

<?php if ($bolehEdit): ?>
<h3>Tambah Mahasiswa</h3>

<form method="POST">
    <input type="hidden" name="aksi" value="tambah">
    <input name="nim" placeholder="NIM" required>
    <input name="nama" placeholder="Nama" required>
    <input name="jurusan" placeholder="Jurusan" required>
    <button type="submit">Tambah</button>
</form>
<?php endif; ?>

<h3>Daftar Mahasiswa</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <?php if ($bolehEdit): ?>
        <th>Aksi</th>
    <?php endif; ?>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>

    <?php if ($bolehEdit): ?>
    <form method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <td><input name="nim" value="<?= htmlspecialchars($row['nim']) ?>"></td>
        <td><input name="nama" value="<?= htmlspecialchars($row['nama']) ?>"></td>
        <td><input name="jurusan" value="<?= htmlspecialchars($row['jurusan']) ?>"></td>
        <td>
            <button type="submit">Simpan</button>
    </form>

    <?php if ($role === 'admin'): ?>
        <form method="POST">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button type="submit" onclick="return confirm('Hapus data ini?')">
                Hapus
            </button>
        </form>
    <?php endif; ?>
        </td>
    <?php else: ?>
        <td><?= htmlspecialchars($row['nim']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['jurusan']) ?></td>
    <?php endif; ?>
</tr>
<?php endwhile; ?>
</table>

<p><a href="dashboard.php">Kembali ke Dashboard</a></p>
<a href="logout.php">Logout</a>