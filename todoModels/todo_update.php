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
    echo "Invalid task id.";
    exit;
}

$todo = new Todo();
$item = $todo->getTodoById($id, $userId);

if (!$item) {
    echo "Task not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div id="site-container">

        <main id="edit-main" class="card2">
            <section id="edit-box">
                <h2 id="form-title">Edit</h2>
            
                <form id="edit-form" action="todo_update_save.php" method="post">
                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

                    <div class="form-row">
                        <label for="task" class="form-label">Task</label>
                        <input id="task" class="form-input" type="text" name="task" value="<?= htmlspecialchars($item['task']) ?>" required>
                    </div>

                    <div class="form-row">
                        <label for="priority" class="form-label">Priority</label>
                        <select id="priority" class="form-input" name="priority">
                            <option value="High" <?= $item['priority'] === 'High' ? 'selected' : '' ?>>High</option>
                            <option value="Medium" <?= $item['priority'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="Low" <?= $item['priority'] === 'Low' ? 'selected' : '' ?>>Low</option>
                            <option value="NA" <?= $item['priority'] === 'NA' ? 'selected' : '' ?>>NA</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <button id="save-task" class="btn" type="submit">Save</button>
                        <a id="cancel-link" class="btn link" href="../dashboard.php">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>