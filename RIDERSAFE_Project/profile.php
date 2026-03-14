<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /RIDERSAFE_Project/login.php'); exit();
}

$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT fullname, email, account_type, created_at FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="page-body">
<div class="dashboard">
    <h1 class="dash-title">My Profile</h1>
    <div class="dash-grid">
        <div class="dash-card">
            <div class="card-icon">👤</div>
            <h3>Account Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Role:</strong> <?php echo strtoupper(htmlspecialchars($user['account_type'])); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
        </div>
        <div class="dash-card">
            <div class="card-icon">🔗</div>
            <h3>Quick Links</h3>
            <?php if ($user['account_type'] === 'rider'): ?>
                <a href="/RIDERSAFE_Project/rider_home.php"  class="btn btn-primary  full" style="margin-bottom:10px;">Go to Dashboard</a>
                <a href="/RIDERSAFE_Project/rider_page.php"  class="btn btn-teal     full" style="margin-bottom:10px;">Rider Console</a>
                <a href="/RIDERSAFE_Project/button_page.php" class="btn btn-secondary full">Safety Button</a>
            <?php else: ?>
                <a href="/RIDERSAFE_Project/contact_home.php" class="btn btn-primary full" style="margin-bottom:10px;">Go to Dashboard</a>
                <a href="/RIDERSAFE_Project/contact_page.php" class="btn btn-teal    full">Monitoring View</a>
            <?php endif; ?>
            <a href="/RIDERSAFE_Project/process/logout.php" class="btn btn-secondary full" style="margin-top:10px;">Logout</a>
        </div>
    </div>
</div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
