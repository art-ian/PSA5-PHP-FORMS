<?php
session_start();

// Destroy session
session_unset();
session_destroy();

// Redirect back
header("Location: favoriteColor.php");
exit();
?>