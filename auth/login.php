<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    $_SESSION['username'] = $username;

    if ($admin && $admin['password'] === $password) {
        $_SESSION['admin'] = $admin['id'];
        header('Location: admin.php');
        exit;
    } else {
        $_SESSION['error'] = 'Неверный логин или пароль';
        header('Location: login_form.php');
        exit;
    }
}
