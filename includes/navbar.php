<!-- Navigation Bar -->
<nav class="navbar">
    <div class="container navbar-container">
        <a href="<?php echo BASE_URL; ?>/index.php" class="navbar-brand">🎓 Event Manager</a>
        
        <button class="navbar-toggle">☰</button>
        
        <ul class="navbar-menu">
            <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/events/index.php">Events</a></li>
            
            <?php if (isLoggedIn()): ?>
                <li><a href="<?php echo BASE_URL; ?>/events/my-events.php">My Events</a></li>
                
                <?php if (isAdmin()): ?>
                    <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/analytics.php">Analytics</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/events/manage.php">Manage Events</a></li>
                <?php endif; ?>
                
                <li><a href="<?php echo BASE_URL; ?>/auth/profile.php">Profile</a></li>
                <li><a href="<?php echo BASE_URL; ?>/auth/logout.php" class="btn btn-danger btn-sm">Logout</a></li>
            <?php else: ?>
                <li><a href="<?php echo BASE_URL; ?>/auth/login.php">Login</a></li>
                <li><a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary btn-sm">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<?php
// Display flash messages
$flash = getFlashMessage();
if ($flash):
?>
    <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'error' : 'info'); ?>" style="margin: 1rem auto; max-width: 1200px;">
        <?php echo htmlspecialchars($flash['message']); ?>
    </div>
<?php endif; ?>
