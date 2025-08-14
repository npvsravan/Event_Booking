<?php
include("../includes/auth.php");
session_start();
session_destroy();
header("Location: signin.php");
exit;
?>