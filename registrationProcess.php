<?php
session_start();
require_once 'Registration.php';

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirmPassword = isset($_POST['confirmPassword']) ? trim($_POST['confirmPassword']) : '';

$reg = new Registration();
$result = $reg->register($name, $username, $password, $confirmPassword);

if ($result['result']) {
    $_SESSION['registration_success'] = $result['message'];
    header("Location: index.php");
    exit;
} else {
    $_SESSION['registration_error'] = $result['message'];
    header("Location: register.php");
    exit;
}