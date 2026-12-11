<?php
// Controller: Admin Login
session_start();
require "config.php";
require "functions.php";
require "models/Admin.php";

// already logged in: go straight to the dashboard
if (isset($_SESSION["admin_id"])) {
    header("Location: admin-dashboard.php");
    exit;
}

$adminModel = new Admin($conn);
$errors = [];
$message = "";

// email saved by "Remember me" (cookie)
$email = $_COOKIE["remember_email"] ?? "";

// message from the registration page
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Please enter email and password.";
    } else {
        $admin = $adminModel->login($email, $password);

        if ($admin == null) {
            $errors[] = "Invalid email or password.";
        } else {
            // Remember me: keep the email for 30 days
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, time() + 30 * 24 * 60 * 60);
            } else {
                setcookie("remember_email", "", time() - 3600);
            }

            $_SESSION["admin_id"]   = $admin["id"];
            $_SESSION["admin_name"] = $admin["full_name"];
            header("Location: admin-dashboard.php");
            exit;
        }
    }
}

require "views/admin-login.php";
?>
