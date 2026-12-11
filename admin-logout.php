<?php
// Controller: Logout (end the session)
session_start();
session_destroy();
header("Location: admin-login.php");
exit;
?>
