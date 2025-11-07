<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();

// Get user's registered events
$stmt = $db->prepare("SELECT e.*, r.timestamp as registered_at, r.registration_status,
                      (SELECT COUNT(*) FROM registrations WHERE event_id = e.event_id AND registration_status = 'registered') as registered_count
                      FROM registrations r
                      JOIN events e ON r.event_id = e.event_id
                      WHERE r.user_id = ?
                      ORDER BY e.event_date ASC");
$stmt->execute([$_SESSION['user_id']]);
$myEvents = $stmt->fetchAll();

// Separate events by status
$upcomingEvents = array_filter($myEvents, fn($e) => $e['status'] === 'upcoming');
$pastEvents = array_filter($myEvents, fn($e) => $e['status'] === 'completed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">My Events</h1>

        <!-- Statistics -->
        <div class="grid grid-3 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo count($myEvents); ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Total Registrations</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--secondary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo count($upcomingEvents); ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Upcoming Events</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--text-light); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        <?php echo count($pastEvents); ?>
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Past Events</p>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <h2 class="mb-3">Upcoming Events</h2>
        <?php if (count($upcomingEvents) > 0): ?>
            <div class="grid grid-2 mb-4">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <div>
                                <span class="badge badge-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                                <span class="badge badge-success">Registered</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                            <div style="margin-top: 1rem;">
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📅 Date:</strong> <?php echo formatDate($event['event_date']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>🕒 Time:</strong> <?php echo formatTime($event['event_time']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📝 Registered On:</strong> <?php echo formatDate($event['registered_at']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="flex gap-2">
                                <a href="<?php echo BASE_URL; ?>/events/details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                <a href="<?php echo BASE_URL; ?>/events/cancel-registration.php?id=<?php echo $event['event_id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to cancel your registration?')">Cancel Registration</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-4">
                You haven't registered for any upcoming events yet. <a href="<?php echo BASE_URL; ?>/events/index.php">Browse events</a> to get started!
            </div>
        <?php endif; ?>

        <!-- Past Events -->
        <h2 class="mb-3">Past Events</h2>
        <?php if (count($pastEvents) > 0): ?>
            <div class="grid grid-2">
                <?php foreach ($pastEvents as $event): ?>
                    <div class="card" style="opacity: 0.8;">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="badge badge-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                        </div>
                        <div class="card-body">
                            <p style="margin-bottom: 0.5rem;">
                                <strong>📅 Date:</strong> <?php echo formatDate($event['event_date']); ?>
                            </p>
                            <p style="margin-bottom: 0.5rem;">
                                <strong>🕒 Time:</strong> <?php echo formatTime($event['event_time']); ?>
                            </p>
                            <p style="margin-bottom: 0.5rem;">
                                <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                            </p>
                            <p style="margin-bottom: 0.5rem;">
                                <strong>Status:</strong> 
                                <span class="badge badge-<?php echo $event['registration_status'] === 'attended' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($event['registration_status']); ?>
                                </span>
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="<?php echo BASE_URL; ?>/events/details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-outline btn-sm">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                No past events yet.
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
