<?php
session_start();   // session start
session_unset();   // saare session variables remove
session_destroy(); // session destroy

// login ya home page pe redirect
header("Location: login.php");
exit();
?>