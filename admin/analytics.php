<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Overall Statistics
$stats = [];

// Total events by status
$stmt = $db->query("SELECT status, COUNT(*) as count FROM events GROUP BY status");
$eventsByStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Total users
$stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$stats['total_users'] = $stmt->fetch()['total'];

// Total events
$stmt = $db->query("SELECT COUNT(*) as total FROM events");
$stats['total_events'] = $stmt->fetch()['total'];

// Total registrations
$stmt = $db->query("SELECT COUNT(*) as total FROM registrations");
$stats['total_registrations'] = $stmt->fetch()['total'];

// Average registrations per event
$stats['avg_registrations'] = $stats['total_events'] > 0 
    ? round($stats['total_registrations'] / $stats['total_events'], 1) 
    : 0;

// Events by category
$stmt = $db->query("SELECT category, COUNT(*) as count FROM events GROUP BY category ORDER BY count DESC");
$eventsByCategory = $stmt->fetchAll();

// Registrations by month (last 6 months)
$stmt = $db->query("SELECT DATE_FORMAT(timestamp, '%Y-%m') as month, COUNT(*) as count 
                    FROM registrations 
                    WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                    GROUP BY month 
                    ORDER BY month ASC");
$registrationsByMonth = $stmt->fetchAll();

// Top 10 most popular events
$stmt = $db->query("SELECT e.title, e.event_date, COUNT(r.reg_id) as reg_count,
                    e.max_participants,
                    ROUND((COUNT(r.reg_id) / e.max_participants) * 100, 1) as fill_rate
                    FROM events e 
                    LEFT JOIN registrations r ON e.event_id = r.event_id 
                    GROUP BY e.event_id 
                    ORDER BY reg_count DESC 
                    LIMIT 10");
$popularEvents = $stmt->fetchAll();

// Most active users
$stmt = $db->query("SELECT u.name, u.student_id, COUNT(r.reg_id) as reg_count 
                    FROM users u 
                    JOIN registrations r ON u.user_id = r.user_id 
                    WHERE u.is_admin = 0
                    GROUP BY u.user_id 
                    ORDER BY reg_count DESC 
                    LIMIT 10");
$activeUsers = $stmt->fetchAll();

// Registration status distribution
$stmt = $db->query("SELECT registration_status, COUNT(*) as count 
                    FROM registrations 
                    GROUP BY registration_status");
$registrationsByStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <style>
        .stat-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: var(--shadow);
        }
        .progress-bar {
            background-color: var(--light-color);
            border-radius: 1rem;
            height: 20px;
            overflow: hidden;
            margin-top: 0.5rem;
        }
        .progress-fill {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            height: 100%;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="flex justify-between items-center mb-4">
            <h1>Analytics Dashboard</h1>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline">Back to Dashboard</a>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-4 mb-4">
            <div class="stat-card">
                <h3><?php echo $stats['total_events']; ?></h3>
                <p>Total Events</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #059669 100%);">
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);">
                <h3><?php echo $stats['total_registrations']; ?></h3>
                <p>Total Registrations</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);">
                <h3><?php echo $stats['avg_registrations']; ?></h3>
                <p>Avg. Registrations/Event</p>
            </div>
        </div>

        <!-- Charts and Analytics -->
        <div class="grid grid-2 mb-4">
            <!-- Events by Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Events by Status</h3>
                </div>
                <div class="card-body">
                    <?php 
                    $statusColors = [
                        'upcoming' => 'primary',
                        'ongoing' => 'warning',
                        'completed' => 'secondary',
                        'cancelled' => 'danger'
                    ];
                    foreach ($eventsByStatus as $status => $count): 
                    ?>
                        <div style="margin-bottom: 1rem;">
                            <div class="flex justify-between items-center">
                                <span style="font-weight: 500; text-transform: capitalize;"><?php echo $status; ?></span>
                                <span class="badge badge-<?php echo $statusColors[$status] ?? 'primary'; ?>"><?php echo $count; ?></span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo ($count / max($stats['total_events'], 1)) * 100; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Events by Category -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Events by Category</h3>
                </div>
                <div class="card-body">
                    <?php foreach ($eventsByCategory as $cat): ?>
                        <div style="margin-bottom: 1rem;">
                            <div class="flex justify-between items-center">
                                <span style="font-weight: 500;"><?php echo htmlspecialchars($cat['category']); ?></span>
                                <span class="badge badge-primary"><?php echo $cat['count']; ?></span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo ($cat['count'] / max($stats['total_events'], 1)) * 100; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Registration Trends -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Registration Trends (Last 6 Months)</h3>
            </div>
            <div class="card-body">
                <?php if (count($registrationsByMonth) > 0): ?>
                    <div style="display: flex; align-items: flex-end; gap: 1rem; height: 200px;">
                        <?php 
                        $maxCount = max(array_column($registrationsByMonth, 'count'));
                        foreach ($registrationsByMonth as $month): 
                            $height = ($month['count'] / max($maxCount, 1)) * 100;
                        ?>
                            <div style="flex: 1; text-align: center;">
                                <div style="background: linear-gradient(to top, var(--primary-color), var(--secondary-color)); 
                                           height: <?php echo $height; ?>%; 
                                           border-radius: 0.25rem 0.25rem 0 0;
                                           min-height: 20px;
                                           position: relative;">
                                    <span style="position: absolute; top: -25px; left: 50%; transform: translateX(-50%); font-weight: 600;">
                                        <?php echo $month['count']; ?>
                                    </span>
                                </div>
                                <p style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--text-light);">
                                    <?php echo date('M Y', strtotime($month['month'] . '-01')); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center" style="color: var(--text-light);">No registration data available</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tables -->
        <div class="grid grid-2">
            <!-- Most Popular Events -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Most Popular Events</h3>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Registrations</th>
                                <th>Fill Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($popularEvents as $event): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo $event['reg_count']; ?> / <?php echo $event['max_participants']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $event['fill_rate'] >= 80 ? 'success' : ($event['fill_rate'] >= 50 ? 'warning' : 'primary'); ?>">
                                        <?php echo $event['fill_rate']; ?>%
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Most Active Users -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Most Active Users</h3>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Student ID</th>
                                <th>Registrations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeUsers as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['student_id']); ?></td>
                                <td>
                                    <span class="badge badge-primary"><?php echo $user['reg_count']; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
