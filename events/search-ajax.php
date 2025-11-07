<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get all categories
$categoriesStmt = $db->query("SELECT DISTINCT category FROM events WHERE category IS NOT NULL ORDER BY category");
$categories = $categoriesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Events - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">Search Events with AJAX</h1>

        <!-- AJAX Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="grid grid-3" style="gap: 1rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="ajax-search" class="form-label">Search</label>
                        <input type="text" id="ajax-search" class="form-control" placeholder="Search events...">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="ajax-category" class="form-label">Category</label>
                        <select id="ajax-category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="ajax-status" class="form-label">Status</label>
                        <select id="ajax-status" class="form-select">
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="alert alert-info mt-3" style="margin-bottom: 0;">
                    🔍 Type to search in real-time. Results update automatically as you type or change filters.
                </div>
            </div>
        </div>

        <!-- Results Container -->
        <div id="events-results">
            <div class="spinner"></div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/ajax.js"></script>
    <script>
        // Load initial results
        document.addEventListener('DOMContentLoaded', function() {
            searchEventsAjax();
        });
    </script>
</body>
</html>
