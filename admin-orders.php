<?php
// Controller: All Orders (list + Mark Delivered)
require "check-login.php";
require "models/Order.php";

$orderModel = new Order($conn);

// "Mark Delivered" button sends a POST with deliver_id
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["deliver_id"])) {
    $orderModel->markDelivered((int) $_POST["deliver_id"]);
    $_SESSION["message"] = "Order marked as delivered.";
    header("Location: admin-orders.php");
    exit;
}

$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$orders = $orderModel->all();
for ($i = 0; $i < count($orders); $i++) {
    $orders[$i]["items"] = $orderModel->items($orders[$i]["id"]);
}

$active = "orders";
require "views/admin-orders.php";
?>
