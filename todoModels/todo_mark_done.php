<?php
session_start();
require_once 'Todo.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$userId = $_SESSION['user_id'];

if ($id <= 0) {
    header("Location: ../dashboard.php");
    exit;
}

$todo = new Todo();
$todo->toggleStatus($id, $userId);

header("Location: ../dashboard.php");
exit;