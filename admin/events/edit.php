<?php
require_once __DIR__ . '/../../config/functions.php';
require_once __DIR__ . '/../../config/database.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$eventId = intval($_GET['id'] ?? 0);

if (!$eventId) {
    header('Location: ' . BASE_URL . '/admin/events/manage.php');
    exit();
}

// Get event details
$stmt = $db->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    setFlashMessage('Event not found.', 'error');
    header('Location: ' . BASE_URL . '/admin/events/manage.php');
    exit();
}

$errors = [];
$formData = $event;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $formData = [
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'event_date' => sanitizeInput($_POST['event_date'] ?? ''),
        'event_time' => sanitizeInput($_POST['event_time'] ?? ''),
        'venue' => sanitizeInput($_POST['venue'] ?? ''),
        'organizer' => sanitizeInput($_POST['organizer'] ?? ''),
        'max_participants' => intval($_POST['max_participants'] ?? 100),
        'category' => sanitizeInput($_POST['category'] ?? ''),
        'status' => sanitizeInput($_POST['status'] ?? 'upcoming')
    ];

    // Validation
    if (empty($formData['title'])) {
        $errors[] = 'Event title is required';
    }

    if (empty($formData['description'])) {
        $errors[] = 'Event description is required';
    }

    if (empty($formData['event_date'])) {
        $errors[] = 'Event date is required';
    }

    if (empty($formData['event_time'])) {
        $errors[] = 'Event time is required';
    }

    if (empty($formData['venue'])) {
        $errors[] = 'Venue is required';
    }

    if (empty($formData['organizer'])) {
        $errors[] = 'Organizer is required';
    }

    // Update event if no errors
    if (empty($errors)) {
        $stmt = $db->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, 
                              venue = ?, organizer = ?, max_participants = ?, category = ?, status = ? 
                              WHERE event_id = ?");
        
        if ($stmt->execute([
            $formData['title'],
            $formData['description'],
            $formData['event_date'],
            $formData['event_time'],
            $formData['venue'],
            $formData['organizer'],
            $formData['max_participants'],
            $formData['category'],
            $formData['status'],
            $eventId
        ])) {
            setFlashMessage('Event updated successfully!', 'success');
            header('Location: ' . BASE_URL . '/admin/events/manage.php');
            exit();
        } else {
            $errors[] = 'Failed to update event. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container py-5">
        <a href="<?php echo BASE_URL; ?>/admin/events/manage.php" class="btn btn-outline btn-sm mb-3">← Back to Manage Events</a>

        <div style="max-width: 800px; margin: 0 auto;">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Edit Event</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <ul style="margin: 0; padding-left: 1.5rem;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form id="eventForm" method="POST" action="">
                        <div class="form-group">
                            <label for="title" class="form-label">Event Title *</label>
                            <input type="text" id="title" name="title" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['title']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">Description *</label>
                            <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($formData['description']); ?></textarea>
                        </div>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="event_date" class="form-label">Event Date *</label>
                                <input type="date" id="event_date" name="event_date" class="form-control" 
                                       value="<?php echo htmlspecialchars($formData['event_date']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="event_time" class="form-label">Event Time *</label>
                                <input type="time" id="event_time" name="event_time" class="form-control" 
                                       value="<?php echo htmlspecialchars($formData['event_time']); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="venue" class="form-label">Venue *</label>
                            <input type="text" id="venue" name="venue" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['venue']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="organizer" class="form-label">Organizer *</label>
                            <input type="text" id="organizer" name="organizer" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['organizer']); ?>" required>
                        </div>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="category" class="form-label">Category</label>
                                <select id="category" name="category" class="form-select">
                                    <option value="Workshop" <?php echo $formData['category'] === 'Workshop' ? 'selected' : ''; ?>>Workshop</option>
                                    <option value="Seminar" <?php echo $formData['category'] === 'Seminar' ? 'selected' : ''; ?>>Seminar</option>
                                    <option value="Hackathon" <?php echo $formData['category'] === 'Hackathon' ? 'selected' : ''; ?>>Hackathon</option>
                                    <option value="Conference" <?php echo $formData['category'] === 'Conference' ? 'selected' : ''; ?>>Conference</option>
                                    <option value="Bootcamp" <?php echo $formData['category'] === 'Bootcamp' ? 'selected' : ''; ?>>Bootcamp</option>
                                    <option value="Webinar" <?php echo $formData['category'] === 'Webinar' ? 'selected' : ''; ?>>Webinar</option>
                                    <option value="Other" <?php echo $formData['category'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="max_participants" class="form-label">Max Participants</label>
                                <input type="number" id="max_participants" name="max_participants" class="form-control" 
                                       value="<?php echo htmlspecialchars($formData['max_participants']); ?>" min="1">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="upcoming" <?php echo $formData['status'] === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="ongoing" <?php echo $formData['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="completed" <?php echo $formData['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $formData['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Event</button>
                            <a href="<?php echo BASE_URL; ?>/admin/events/manage.php" class="btn btn-outline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
