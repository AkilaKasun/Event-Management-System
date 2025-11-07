<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Get all users
$stmt = $db->query("SELECT u.*, 
                    (SELECT COUNT(*) FROM registrations WHERE user_id = u.user_id) as reg_count
                    FROM users u 
                    ORDER BY u.created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="flex justify-between items-center mb-4">
            <h1>Manage Users</h1>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline">Back to Dashboard</a>
        </div>

        <div class="card">
            <div class="card-body">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Student ID</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Registrations</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($user['contact_number']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $user['is_admin'] ? 'danger' : 'primary'; ?>">
                                        <?php echo $user['is_admin'] ? 'Admin' : 'Student'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?php echo $user['reg_count']; ?></span>
                                </td>
                                <td><?php echo formatDate($user['created_at']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (count($users) === 0): ?>
                    <p class="text-center" style="color: var(--text-light); padding: 2rem;">No users found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
