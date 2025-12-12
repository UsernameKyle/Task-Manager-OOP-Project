<?php
session_start();

// Clear session and return to login
$_SESSION = [];
session_unset();
session_destroy();

header("Location: index.php");
exit;
