<?php
session_start();
require_once 'Todo.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$task = isset($_POST['task']) ? trim($_POST['task']) : '';
$priority = isset($_POST['priority']) ? trim($_POST['priority']) : 'NA';

if ($task === '') {
    // Simple validation - could set a session error message
    header("Location: ../dashboard.php");
    exit;
}

$todo = new Todo();
$todo->add($userId, $task, $priority);

header("Location: ../dashboard.php");
exit;