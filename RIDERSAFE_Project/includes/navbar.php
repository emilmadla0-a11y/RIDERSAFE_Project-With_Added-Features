<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="nav-flex">
        <a href="/RIDERSAFE_Project/index.php" class="logo-link">
            <img src="/RIDERSAFE_Project/assets/logo.png" alt="RiderSafe Logo" class="nav-logo-img">
            <span class="nav-brand-text">RiderSafe</span>
        </a>

        <div class="nav-links" id="navLinks">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/RIDERSAFE_Project/home.php" class="nav-item">Home</a>

                <?php if ($_SESSION['account_type'] === 'rider'): ?>
                    <a href="/RIDERSAFE_Project/rider_home.php" class="nav-item">Dashboard</a>
                    <a href="/RIDERSAFE_Project/rider_page.php" class="nav-item">Console</a>
                    <a href="/RIDERSAFE_Project/button_page.php" class="nav-item">Safety Button</a>
                <?php else: ?>
                    <a href="/RIDERSAFE_Project/contact_home.php" class="nav-item">Dashboard</a>
                    <a href="/RIDERSAFE_Project/contact_page.php" class="nav-item">Monitoring</a>
                <?php endif; ?>
                
                <a href="/RIDERSAFE_Project/profile.php" class="nav-item">Profile</a>
                <a href="/RIDERSAFE_Project/process/logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="/RIDERSAFE_Project/landing.php" class="nav-item">Home</a>
                <a href="/RIDERSAFE_Project/login.php" class="nav-item">Login</a>
                <a href="/RIDERSAFE_Project/register.php" class="btn-primary">Get Started</a>
            <?php endif; ?>
        </div>
        <span class="menu-btn" id="menuBtn">☰</span>
    </div>
</nav>