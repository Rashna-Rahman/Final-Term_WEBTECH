<?php
// Controller: Manage Customers (list + delete)
require "check-login.php";
require "models/Customer.php";

$customerModel = new Customer($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $customerModel->delete((int) $_POST["delete_id"]);
    $_SESSION["message"] = "Customer deleted.";
    header("Location: admin-customers.php");
    exit;
}

$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$customers = $customerModel->all();
$active = "customers";
require "views/admin-customers.php";
?>
