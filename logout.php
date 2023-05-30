<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Delete the session cookie by setting its expiration time to the past
setcookie(session_name(), "", time() - 3600);

// Redirect to the login page
header("Location: login.php");
exit();
?>
