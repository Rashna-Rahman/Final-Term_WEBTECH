<?php
// Controller: Edit Food (opened as admin-edit-food.php?id=3)
require "check-login.php";
require "models/Food.php";

$foodModel = new Food($conn);
$id = (int) ($_GET["id"] ?? 0);
$food = $foodModel->find($id);

// wrong id: go back to the menu
if ($food == null) {
    $_SESSION["message"] = "Food not found.";
    header("Location: admin-menu.php");
    exit;
}

$errors = [];
$message = "";
$categories = ["Burger", "Pizza", "Rice", "Chicken", "Snacks", "Drinks", "Desserts"];
$images = ["burger.svg" => "Burger", "pizza.svg" => "Pizza", "biryani.svg" => "Biryani / Rice",
           "chicken.svg" => "Chicken", "fries.svg" => "Fries", "coffee.svg" => "Coffee",
           "lemonade.svg" => "Juice", "cake.svg" => "Cake"];

// first visit: show the saved values in the form
$foodName    = $food["food_name"];
$category    = $food["category"];
$price       = $food["price"];
$description = $food["description"];
$image       = $food["image"];
$available   = $food["available"] == 1;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $foodName    = test_input($_POST["food_name"] ?? "");
    $category    = test_input($_POST["category"] ?? "");
    $price       = test_input($_POST["price"] ?? "");
    $description = test_input($_POST["description"] ?? "");
    $image       = test_input($_POST["image"] ?? "");
    $available   = isset($_POST["available"]);

    if ($foodName === "") {
        $errors[] = "Food name is required.";
    }
    if (!in_array($category, $categories)) {
        $errors[] = "Please select a category.";
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be more than 0.";
    }
    if (!array_key_exists($image, $images)) {
        $errors[] = "Please select an image.";
    }

    if (count($errors) == 0) {
        $foodModel->update($id, $foodName, $category, $price, $description, $image, $available ? 1 : 0);
        $_SESSION["message"] = "Food item updated.";
        header("Location: admin-menu.php");
        exit;
    }
}

$active = "menu";
require "views/admin-edit-food.php";
?>
