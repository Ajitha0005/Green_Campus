<?php
// auth_process.php - Process login
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=Please fill in all fields");
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        }
        else {
            header("Location: index.php?error=Invalid email or password");
            exit();
        }
    }
    catch (PDOException $e) {
        header("Location: index.php?error=Database error: " . $e->getMessage());
        exit();
    }
}
else {
    header("Location: index.php");
    exit();
}
?>
