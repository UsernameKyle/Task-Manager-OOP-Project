<?php
session_start();
require_once 'Todo.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$newTask = isset($_POST['task']) ? trim($_POST['task']) : '';
$newPriority = isset($_POST['priority']) ? trim($_POST['priority']) : 'NA';
$userId = $_SESSION['user_id'];

if ($id <= 0 || $newTask === '') {
    header("Location: ../dashboard.php");
    exit;
}

$todo = new Todo();
$todo->update($id, $userId, $newTask, $newPriority);

header("Location: ../dashboard.php");
exit;