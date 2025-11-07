<?php
require_once __DIR__ . '/../../config/functions.php';
require_once __DIR__ . '/../../config/database.php';

requireAdmin();

$eventId = intval($_GET['id'] ?? 0);

if (!$eventId) {
    header('Location: ' . BASE_URL . '/admin/events/manage.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Check if event exists
$stmt = $db->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    setFlashMessage('Event not found.', 'error');
    header('Location: ' . BASE_URL . '/admin/events/manage.php');
    exit();
}

// Delete event (cascading delete will remove registrations)
$stmt = $db->prepare("DELETE FROM events WHERE event_id = ?");

if ($stmt->execute([$eventId])) {
    setFlashMessage('Event deleted successfully.', 'success');
} else {
    setFlashMessage('Failed to delete event.', 'error');
}

header('Location: /admin/events/manage.php');
exit();
?>
