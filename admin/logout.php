<?php
require_once '../config.php';

logoutUser();
header("Location: login.php");
exit;
?>
