<?php
session_start();

require_once 'Login.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

$login = new Login();
$result = $login->login($username, $password);

if ($result['result']) {
    // Save user info to session so dashboard shows their data and tasks
    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['name'] = $result['name'];

    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['login_error'] = $result['message'];
    header("Location: index.php");
    exit;
}