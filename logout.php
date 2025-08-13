<?php
require_once 'config/auth.php';

if (isLoggedIn()) {
    session_destroy();
}

header('Location: login.php?success=logout');
exit();
?>
