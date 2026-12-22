

<?php
header("Content-Type: application/json");

require_once "config.php";
require_once "models/Food.php";

$keyword = isset($_GET["keyword"])
    ? trim($_GET["keyword"])
    : "";

$category = isset($_GET["category"])
    ? trim($_GET["category"])
    : "All";

$foodModel = new Food($conn);

$foods = $foodModel->searchAvailable($keyword, $category);

echo json_encode($foods);
?>
