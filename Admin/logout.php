<?php
session_start();
session_unset();  // remove all session variables
session_destroy(); // destroy the session

// redirect to user's homepage
header("Location: ../User/index.php");
exit;
?>
