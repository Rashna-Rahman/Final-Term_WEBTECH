<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Admin Registration</title>
    <link rel="stylesheet" href="admin-registration.css">
</head>

<body>

    <div class="auth-page">

        <!-- Left Side -->
        <section class="auth-left">

            <a href="index.php" class="logo">
                <img src="images/logo.svg" alt="Logo">
                <strong>Foodie<span>Rest</span></strong>
            </a>

            <h1>Join<br>FoodieRest</h1>

            <p>Create an admin account to manage the restaurant</p>

            <ul class="feature-list">
                <li>🥗 Fresh Ingredients</li>
                <li>⚡ Fast Service</li>
                <li>😋 Great Taste</li>
            </ul>

        </section>

        <!-- Right Side -->
        <section class="auth-right">

            <div class="auth-card">

                <span class="role-pill">Admin</span>

                <h2>Admin Registration</h2>

                <p class="sub">Fill in the form to create your account</p>

                <form method="post" action="admin-registration.php" onsubmit="return validateRegister()">

                    <?php require "views/message.php"; ?>

                    <!-- Personal Information -->
                    <fieldset>

                        <legend>Personal Information</legend>

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" id="fullName" name="full_name" placeholder="Enter your name"
                                   value="<?php echo htmlspecialchars($fullName); ?>">
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email"
                                       value="<?php echo htmlspecialchars($email); ?>">
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX"
                                       value="<?php echo htmlspecialchars($phone); ?>">
                            </div>

                        </div>

                        <div class="form-group">

                            <label>Gender</label>

                            <div class="option-group">

                                <label>
                                    <input type="radio" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>>
                                    Male
                                </label>

                                <label>
                                    <input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>>
                                    Female
                                </label>

                                <label>
                                    <input type="radio" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>>
                                    Other
                                </label>

                            </div>
                        </div>

                    </fieldset>

                    <!-- Account Information -->
                    <fieldset>

                        <legend>Account Information</legend>

                        <div class="form-group">
                            <label>Admin Secret Code</label>
                            <input type="password" id="adminCode" name="admin_code" placeholder="Enter admin code">

                            <p class="hint">
                                Only the restaurant owner can give this code.
                            </p>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" id="password" name="password" placeholder="Min 6 characters">
                            </div>

                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" id="confirmPassword" name="confirm_password" placeholder="Type again">
                            </div>

                        </div>

                        <label class="check-label">
                            <input type="checkbox" id="agree" name="agree">
                            I agree to the terms and conditions
                        </label>

                    </fieldset>

                    <!-- Buttons -->
                    <div class="form-buttons">

                        <input type="submit" value="Register" class="btn btn-primary">

                        <input type="reset" value="Reset" class="btn btn-outline">

                    </div>

                </form>

                <p class="auth-switch">
                    Already have an account?
                    <a href="admin-login.php">Login here</a>
                </p>

            </div>

        </section>

    </div>

    <script src="auth.js"></script>

</body>
</html>
