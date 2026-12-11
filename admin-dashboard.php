<?php
// Controller: Admin Dashboard
require "check-login.php";
require "models/Food.php";
require "models/Order.php";

$foodModel  = new Food($conn);
$orderModel = new Order($conn);

$totalMenu      = $foodModel->count();
$todayOrders    = $orderModel->countToday();
$pendingOrders  = $orderModel->countPending();
$deliveredToday = $orderModel->countDeliveredToday();

// last 5 orders, each with its food items
$recentOrders = $orderModel->recent(5);
for ($i = 0; $i < count($recentOrders); $i++) {
    $recentOrders[$i]["items"] = $orderModel->items($recentOrders[$i]["id"]);
}

$today  = date("j M Y");
$active = "dashboard";   // which sidebar link is highlighted
require "views/admin-dashboard.php";
?>
