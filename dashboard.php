<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (time() - $_SESSION['last_activity'] > 900) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

$_SESSION['last_activity'] = time();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>Selamat datang,
    <?php echo htmlspecialchars($_SESSION['username']); ?>
</p>

<p>Role:
    <?php echo htmlspecialchars($_SESSION['role']); ?>
</p>

<a href="mahasiswa.php">Kelola mahasiswa</a>
<br><br>

<a href="logout.php">Logout</a>

</body>
</html>