<?php
// Controller: Edit Customer (opened as admin-edit-customer.php?id=2)
require "check-login.php";
require "models/Customer.php";

$customerModel = new Customer($conn);
$id = (int) ($_GET["id"] ?? 0);
$customer = $customerModel->find($id);

if ($customer == null) {
    $_SESSION["message"] = "Customer not found.";
    header("Location: admin-customers.php");
    exit;
}

$errors = [];
$message = "";
$fullName = $customer["full_name"];
$email    = $customer["email"];
$phone    = $customer["phone"];
$address  = $customer["address"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = test_input($_POST["full_name"] ?? "");
    $phone    = test_input($_POST["phone"] ?? "");
    $address  = test_input($_POST["address"] ?? "");

    if ($fullName === "") {
        $errors[] = "Full name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullName)) {
        $errors[] = "Name can have only letters and spaces.";
    }
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits and start with 01.";
    }
    if ($address === "") {
        $errors[] = "Address is required.";
    }

    if (count($errors) == 0) {
        $customerModel->update($id, $fullName, $phone, $address);
        $_SESSION["message"] = "Customer updated.";
        header("Location: admin-customers.php");
        exit;
    }
}

$active = "customers";
require "views/admin-edit-customer.php";
?>
