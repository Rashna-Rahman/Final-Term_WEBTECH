<!-- Sidebar (same on every admin page). $active says which link is highlighted -->
<div class="sidebar">

    <a href="admin-dashboard.php" class="logo">
        <img src="images/logo.svg" alt="Logo">
        <strong>Foodie<span>Rest</span></strong>
    </a>

    <div class="side-menu">
        <a href="admin-dashboard.php" class="<?php if ($active == "dashboard") echo "active"; ?>">🏠 Dashboard</a>
        <a href="admin-menu.php" class="<?php if ($active == "menu") echo "active"; ?>">🍽️ Manage Menu</a>
        <a href="admin-orders.php" class="<?php if ($active == "orders") echo "active"; ?>">🧾 All Orders</a>
        <a href="admin-customers.php" class="<?php if ($active == "customers") echo "active"; ?>">👥 Customers</a>
        <a href="admin-logout.php" class="logout">🚪 Logout</a>
    </div>

</div>
