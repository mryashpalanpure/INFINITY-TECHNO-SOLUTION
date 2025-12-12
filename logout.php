<?php
session_start();
session_destroy();
header("Location: priy_kalp_login.php");
exit();
?>
