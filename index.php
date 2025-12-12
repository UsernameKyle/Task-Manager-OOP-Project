<?php
session_start();

$registration_success = $_SESSION['registration_success'] ?? "";
unset($_SESSION['registration_success']);

$login_error = $_SESSION['login_error'] ?? "";
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="site-container">
        <main id="login-main" class="card">
            <section id="login-left" class="panel">
                <!-- Image box (left) -->
                <div id="login-image-box">
                    <img id="login-image" src="img\ToDo_Logo.png" alt="Login image">
                </div>
            </section>

            <section id="login-right" class="panel">
                <div id="login-form-box">
                    <h2 id="form-title">Log in</h2>

                    <div class="panel" style="padding: 8px">
                        <?php if (!empty($registration_success)) : ?>
                            <p class="message success"><?= htmlspecialchars($registration_success) ?></p>
                        <?php endif; ?>

                        <?php if (!empty($login_error)) : ?>
                            <p class="message error"><?= htmlspecialchars($login_error) ?></p>
                        <?php endif; ?>

                        <form action="loginProcess.php" method="post">
                            <div class="form-row">
                                <label for="username" class="form-label">Username</label>
                                <input autocomplete="on" id="username" class="form-input" type="text" name="username" required>
                            </div>

                            <div class="form-row">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" class="form-input" type="password" name="password" required>
                            </div>

                            <div class="form-row">
                                <button id="login-submit" class="btn" type="submit">LOGIN</button>
                            </div>
                        </form>
                    </div>
                    <p id="register-link">Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>