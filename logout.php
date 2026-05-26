<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();

setcookie('login', '', time() - 3600);
setcookie('role', '', time() - 3600);
setcookie('username', '', time() - 3600);

header("Location: login.php");
exit;
?>