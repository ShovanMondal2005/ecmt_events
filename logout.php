<?php
session_start();     // session start
session_unset();     // all session variable clear
session_destroy();   // session  destroy


header("Location: main_dashboard.php");
exit;
?>
