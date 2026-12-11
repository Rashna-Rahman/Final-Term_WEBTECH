<?php
// Controller: Manage Menu (list + delete)
require "check-login.php";
require "models/Food.php";

$foodModel = new Food($conn);

// Delete button sends a POST with delete_id
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $foodModel->delete((int) $_POST["delete_id"]);
    $_SESSION["message"] = "Food item deleted.";
    header("Location: admin-menu.php");   // Post / Redirect / Get
    exit;
}

// message from add, edit or delete
$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$foods  = $foodModel->all();
$active = "menu";
require "views/admin-menu.php";
?>
