<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

$eventId = intval($_GET['id'] ?? 0);

if (!$eventId) {
    header('Location: ' . BASE_URL . '/events/my-events.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Verify the registration belongs to the user
$stmt = $db->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
$stmt->execute([$_SESSION['user_id'], $eventId]);
$registration = $stmt->fetch();

if (!$registration) {
    setFlashMessage('Registration not found.', 'error');
    header('Location: ' . BASE_URL . '/events/my-events.php');
    exit();
}

// Delete the registration
$stmt = $db->prepare("DELETE FROM registrations WHERE user_id = ? AND event_id = ?");

if ($stmt->execute([$_SESSION['user_id'], $eventId])) {
    setFlashMessage('Registration cancelled successfully.', 'success');
} else {
    setFlashMessage('Failed to cancel registration.', 'error');
}

header('Location: ' . BASE_URL . '/events/my-events.php');
exit();
?>
