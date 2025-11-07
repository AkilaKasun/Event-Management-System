<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Total events
$stmt = $db->query("SELECT COUNT(*) as total FROM events");
$stats['total_events'] = $stmt->fetch()['total'];

// Total users
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$stats['total_users'] = $stmt->fetch()['total'];

// Total registrations
$stmt = $db->query("SELECT COUNT(*) as total FROM registrations");
$stats['total_registrations'] = $stmt->fetch()['total'];

// Upcoming events
$stmt = $db->query("SELECT COUNT(*) as total FROM events WHERE status = 'upcoming'");
$stats['upcoming_events'] = $stmt->fetch()['total'];

// Recent registrations
$stmt = $db->query("SELECT r.*, u.name as user_name, e.title as event_title 
                    FROM registrations r 
                    JOIN users u ON r.user_id = u.user_id 
                    JOIN events e ON r.event_id = e.event_id 
                    ORDER BY r.timestamp DESC LIMIT 10");
$recentRegistrations = $stmt->fetchAll();

// Popular events
$stmt = $db->query("SELECT e.title, e.event_date, COUNT(r.reg_id) as reg_count 
                    FROM events e 
                    LEFT JOIN registrations r ON e.event_id = r.event_id 
                    WHERE e.status = 'upcoming'
                    GROUP BY e.event_id 
                    ORDER BY reg_count DESC LIMIT 5");
$popularEvents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">Admin Dashboard</h1>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="flex gap-2">
                    <a href="<?php echo BASE_URL; ?>/admin/events/create.php" class="btn btn-primary">Create New Event</a>
                    <a href="<?php echo BASE_URL; ?>/admin/events/manage.php" class="btn btn-secondary">Manage Events</a>
                    <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-outline">View Users</a>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo $stats['total_events']; ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Total Events</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--secondary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo $stats['total_users']; ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Registered Users</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--warning-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo $stats['total_registrations']; ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Total Registrations</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo $stats['upcoming_events']; ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Upcoming Events</p>
                </div>
            </div>
        </div>

        <div class="grid grid-2">
            <!-- Recent Registrations -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Registrations</h3>
                </div>
                <div class="card-body">
                    <?php if (count($recentRegistrations) > 0): ?>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <?php foreach ($recentRegistrations as $reg): ?>
                                <div style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);">
                                    <p style="font-weight: 600; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($reg['user_name']); ?>
                                    </p>
                                    <p style="color: var(--text-light); font-size: 0.875rem; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($reg['event_title']); ?>
                                    </p>
                                    <p style="color: var(--text-light); font-size: 0.75rem; margin: 0;">
                                        <?php echo formatDate($reg['timestamp']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center" style="color: var(--text-light);">No registrations yet</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Popular Events -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Popular Upcoming Events</h3>
                </div>
                <div class="card-body">
                    <?php if (count($popularEvents) > 0): ?>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <?php foreach ($popularEvents as $event): ?>
                                <div style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);">
                                    <p style="font-weight: 600; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                    </p>
                                    <p style="color: var(--text-light); font-size: 0.875rem; margin: 0;">
                                        <?php echo formatDate($event['event_date']); ?> • 
                                        <span class="badge badge-primary"><?php echo $event['reg_count']; ?> registrations</span>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center" style="color: var(--text-light);">No upcoming events</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
