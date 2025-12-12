<?php
session_start();

$error = $_SESSION['registration_error'] ?? "";
unset($_SESSION['registration_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="site-container">

        <main id="register-main" class="card2">
            <section id="register-box">
                <?php if (!empty($error)) : ?>
                    <p class="message error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <h2 id="form-title">Register an Account</h2>

                <form id="register-form" action="registrationProcess.php" method="post">
                    <table>
                        <td id="register-col-separate">
                            <div class="form-row">
                                <label for="name" class="form-label">Name</label>
                                <input id="name" class="form-input" type="text" name="name" required>
                            </div>
                        </td>
                        <td id="register-col-separate">
                            <div class="form-row">
                                <label for="name" class="form-label">Username</label>
                                <input id="reg-username" class="form-input" type="text" name="username" required>
                            </div>
                        </td>
                    </table>
                    <div class="form-row">
                        <label for="password" class="form-label">Password</label>
                        <input id="reg-password" class="form-input" type="password" name="password" required>
                    </div>

                    <div class="form-row">
                        <label for="password" class="form-label">Confirm Password</label>
                        <input id="reg-password" class="form-input" type="password" name="confirmPassword" required>
                    </div>

                    <table>
                        <td id="register-col-separate">
                            <div class="form-row">
                                <button id="register-submit" class="btn" type="submit">Create account</button>
                            </div>
                        </td>
                        <td id="register-col-separate" style="padding-left: 100px;">
                            <p id="back-login"><a href="index.php">Back to login</a></p>
                        </td>
                    </table>
                    
                </form>
            </section>
        </main>
    </div>
</body>
</html>