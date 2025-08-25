<?php
include("../connect.php");
session_start();

global $conn; 

$datein = $_POST['datein'];
$dateout = $_POST['dateout'];

$_SESSION["datein"] = $datein;
$_SESSION["dateout"] = $dateout;
header("Location: ../money.php");
