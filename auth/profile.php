<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();

// Get user profile
$stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get user's registration count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM registrations WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$registrationCount = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">My Profile</h1>

        <div class="grid grid-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Profile Information</h3>
                </div>
                <div class="card-body">
                    <div style="margin-bottom: 1rem;">
                        <strong>Name:</strong><br>
                        <?php echo htmlspecialchars($user['name']); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Email:</strong><br>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Student ID:</strong><br>
                        <?php echo htmlspecialchars($user['student_id']); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Contact Number:</strong><br>
                        <?php echo htmlspecialchars($user['contact_number']); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Account Type:</strong><br>
                        <?php echo $user['is_admin'] ? 'Administrator' : 'Student'; ?>
                    </div>
                    <div>
                        <strong>Member Since:</strong><br>
                        <?php echo formatDate($user['created_at']); ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Activity Summary</h3>
                </div>
                <div class="card-body">
                    <div style="text-align: center; padding: 2rem 0;">
                        <h2 style="color: var(--primary-color); font-size: 3rem; margin-bottom: 0.5rem;">
                            <?php echo $registrationCount; ?>
                        </h2>
                        <p style="color: var(--text-light); font-weight: 500;">Total Event Registrations</p>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/events/my-events.php" class="btn btn-primary btn-block">View My Events</a>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
