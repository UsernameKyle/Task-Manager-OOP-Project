<?php
session_start();
require_once __DIR__ . '/todoModels/Todo.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$name = $_SESSION['name'];
$userId = $_SESSION['user_id'];

$todo = new Todo();
$todos = $todo->getTodosByUser($userId);
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="site-container">
        <header id="header">
            <div id="header-left">
                <h1 id="title">Dashboard</h1>
                <p id="welcome-text">Welcome, <?= htmlspecialchars($name) ?>!</p>
            </div>

            <div id="header-right">
                <a id="logout-button" class="btn" href="logout.php">Logout</a>
            </div>
        </header>
    

        <div id="add-top-section" class="card">
            <div id="add-top" class="panel">
                <form id="add-task-top-form" action="todoModels/todo_add.php" method="POST">

                    <div class="form-row">
                        <label for="task-top" class="form-label">Task</label>
                        <input id="task-top" class="form-input" type="text" name="task" placeholder="Task description" required>
                    </div>

                    <div class="form-row">
                        <label for="priority-top" class="form-label">Priority</label>
                        <select id="priority-top" class="form-input" name="priority">
                            <option value="NA">NA</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <button id="add-top-save" class="btn" type="submit">Add Task</button>
                    </div>

                </form>
            </div>
        </div>
        <!-- END add-top-section -->

        <main id="dashboard-main" class="card">
            <section id="list-section">

                <h2 id="list-title">Your Tasks</h2>

                <table id="task-table" cellspacing="0">

                    <thead>
                        <tr>
                            <th id="th-id">ID</th>
                            <th id="th-task">Task</th>
                            <th id="th-priority-status">Priority</th>
                            <th id="th-priority-status">Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($todos)) : ?>
                            <tr>
                                <td colspan="5" id="no-task">No Task Added</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($todos as $t) : ?>
                                <tr>
                                    <td id="td-id">
                                        <span class="badge-id">
                                            <?= (int)$t['id'] ?>
                                        </span>
                                    </td>
                                    <td id="td-task"><?= htmlspecialchars($t['task']) ?></td>
                                    <td id="td-badge">
                                        <span class="badge <?= $t['priority'] === 'NA' ? 'priority-na' : 'priority-' . strtolower($t['priority']) ?>">
                                            <?= htmlspecialchars($t['priority']) ?>
                                        </span>
                                    </td>
                                    <td id="td-badge">
                                        <span class="badge <?= strtolower($t['status']) === 'pending' ? 'status-pending' : 'status-done' ?>">
                                            <?= htmlspecialchars($t['status']) ?>
                                        </span>
                                    </td>
                                    <td id="td-actions">
                                        <?php if (strtolower($t['status']) !== 'done') : ?>
                                            <a class="action-link" href="todoModels/todo_mark_done.php?id=<?= (int)$t['id'] ?>">Mark Done</a> |
                                        <?php else : ?>
                                            <a class="action-link" href="todoModels/todo_mark_done.php?id=<?= (int)$t['id'] ?>">Mark Pending</a> |
                                        <?php endif; ?>

                                        <a class="action-link" href="todoModels/todo_update.php?id=<?= (int)$t['id'] ?>">Update</a> |
                                        <a class="action-link" href="todoModels/todo_delete.php?id=<?= (int)$t['id'] ?>" onclick="return confirm('Delete this task?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    
                </table>
            </section>
        </main>
    </div>
</body>
</html>
