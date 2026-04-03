<?php
require_once 'config/config.php';

// Route based on session
if (isLoggedIn()) {
    header("Location: pages/dashboard.php");
} else {
    header("Location: auth/login.php");
}
exit();
?>
