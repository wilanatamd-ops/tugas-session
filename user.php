<?php
require_once "database.php";

class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db->conn;
    }

    // Login pengguna
    public function login($email, $password) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    // Menambahkan pengguna baru
    public function tambahUser($nama, $email, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $hash,
            $role
        );

        return $stmt->execute();
    }
}

$user = new User($db);
?>