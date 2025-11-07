<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get search and filter parameters
$search = sanitizeInput($_GET['search'] ?? '');
$category = sanitizeInput($_GET['category'] ?? '');
$status = sanitizeInput($_GET['status'] ?? 'upcoming');

// Build query
$sql = "SELECT e.*, 
        (SELECT COUNT(*) FROM registrations WHERE event_id = e.event_id AND registration_status = 'registered') as registered_count
        FROM events e WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (e.title LIKE ? OR e.description LIKE ? OR e.organizer LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if (!empty($category)) {
    $sql .= " AND e.category = ?";
    $params[] = $category;
}

if (!empty($status)) {
    $sql .= " AND e.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY e.event_date ASC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Get all categories
$categoriesStmt = $db->query("SELECT DISTINCT category FROM events WHERE category IS NOT NULL ORDER BY category");
$categories = $categoriesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">Browse Events</h1>

        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="">
                    <div class="grid grid-3" style="gap: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <input type="text" name="search" class="form-control" placeholder="Search events..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                            <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['category']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <select name="status" class="form-select">
                                <option value="upcoming" <?php echo $status === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="ongoing" <?php echo $status === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2 flex gap-2">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-outline">Clear Filters</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Events Grid -->
        <?php if (count($events) > 0): ?>
            <div class="grid grid-3">
                <?php foreach ($events as $event): ?>
                    <?php
                    $spotsLeft = $event['max_participants'] - $event['registered_count'];
                    $isFullyBooked = $spotsLeft <= 0;
                    ?>
                    <div class="card event-card" data-category="<?php echo htmlspecialchars($event['category']); ?>">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="badge badge-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 120)) . '...'; ?></p>
                            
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
                                    <strong>👥 Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📊 Available:</strong> 
                                    <span class="<?php echo $isFullyBooked ? 'badge badge-danger' : 'badge badge-success'; ?>">
                                        <?php echo $isFullyBooked ? 'Fully Booked' : "$spotsLeft / {$event['max_participants']} spots"; ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="<?php echo BASE_URL; ?>/events/details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm btn-block">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                No events found matching your criteria. Try adjusting your search filters.
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
