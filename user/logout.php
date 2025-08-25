<?php
session_start();
unset($_SESSION['user_id']);
unset($_SESSION['user_username']);
unset($_SESSION['user_password']);
unset($_SESSION['user_name']);
unset($_SESSION['user_tel']);
unset($_SESSION['user_email']);
unset($_SESSION['user_idcard']);
$_SESSION["login_user"] = "logout";

header('Location: home.php');

?>