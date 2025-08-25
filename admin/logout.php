<?php
session_start();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_tel']);
unset($_SESSION['admin_address']);
header('Location: login.php');

?>