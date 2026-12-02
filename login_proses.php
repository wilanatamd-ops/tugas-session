<?php
session_start();
require_once "user.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];

$result = $user->login($username, $password);

if ($result) {
    session_regenerate_id(true);

    $_SESSION['id'] = $result['id'];
    $_SESSION['username'] = $result['nama'];
    $_SESSION['role'] = $result['role'];
    $_SESSION['last_activity'] = time();

    header("Location: dashboard.php");
    exit;
}

echo "Username atau password salah.";
echo "<br><a href='login.php'>Kembali</a>";
?>