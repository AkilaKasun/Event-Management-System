<?php
require_once __DIR__ . '/../../config/functions.php';
require_once __DIR__ . '/../../config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Get all events
$stmt = $db->query("SELECT e.*, 
                    (SELECT COUNT(*) FROM registrations WHERE event_id = e.event_id) as reg_count,
                    u.name as creator_name
                    FROM events e 
                    LEFT JOIN users u ON e.created_by = u.user_id 
                    ORDER BY e.event_date DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="flex justify-between items-center mb-4">
            <h1>Manage Events</h1>
            <a href="<?php echo BASE_URL; ?>/admin/events/create.php" class="btn btn-primary">Create New Event</a>
        </div>

        <div class="card">
            <div class="card-body">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Venue</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Registrations</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $event): ?>
                            <tr>
                                <td><?php echo $event['event_id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($event['title']); ?></strong><br>
                                    <small style="color: var(--text-light);">
                                        by <?php echo htmlspecialchars($event['creator_name'] ?? 'Unknown'); ?>
                                    </small>
                                </td>
                                <td><?php echo formatDate($event['event_date']); ?></td>
                                <td><?php echo formatTime($event['event_time']); ?></td>
                                <td><?php echo htmlspecialchars($event['venue']); ?></td>
                                <td>
                                    <span class="badge badge-primary">
                                        <?php echo htmlspecialchars($event['category']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $event['status'] === 'upcoming' ? 'success' : 
                                            ($event['status'] === 'ongoing' ? 'warning' : 'secondary'); 
                                    ?>">
                                        <?php echo ucfirst($event['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        <?php echo $event['reg_count']; ?> / <?php echo $event['max_participants']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex gap-2" style="gap: 0.5rem;">
                                        <a href="<?php echo BASE_URL; ?>/events/details.php?id=<?php echo $event['event_id']; ?>" 
                                           class="btn btn-primary btn-sm" title="View">View</a>
                                        <a href="<?php echo BASE_URL; ?>/admin/events/edit.php?id=<?php echo $event['event_id']; ?>" 
                                           class="btn btn-secondary btn-sm" title="Edit">Edit</a>
                                        <a href="<?php echo BASE_URL; ?>/admin/events/delete.php?id=<?php echo $event['event_id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirmDelete('Are you sure you want to delete this event?')" 
                                           title="Delete">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (count($events) === 0): ?>
                    <p class="text-center" style="color: var(--text-light); padding: 2rem;">
                        No events found. <a href="<?php echo BASE_URL; ?>/admin/events/create.php">Create your first event</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
