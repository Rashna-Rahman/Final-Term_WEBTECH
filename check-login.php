<?php
// Every admin page starts with: require "check-login.php";
session_start();
require "config.php";
require "functions.php";

// not logged in as admin: go to the login page
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit;
}

// name shown in the top right corner of every admin page
$adminName = $_SESSION["admin_name"];
?>
