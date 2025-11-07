<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to register for events']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$eventId = intval($input['event_id'] ?? 0);

if (!$eventId) {
    echo json_encode(['success' => false, 'message' => 'Invalid event ID']);
    exit();
}

try {
    // Check if event exists and has spots
    $stmt = $db->prepare("SELECT e.*, 
                          (SELECT COUNT(*) FROM registrations WHERE event_id = e.event_id AND registration_status = 'registered') as registered_count
                          FROM events e WHERE event_id = ?");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
        exit();
    }

    $spotsLeft = $event['max_participants'] - $event['registered_count'];
    if ($spotsLeft <= 0) {
        echo json_encode(['success' => false, 'message' => 'Event is fully booked']);
        exit();
    }

    // Check if already registered
    $stmt = $db->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$_SESSION['user_id'], $eventId]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You are already registered for this event']);
        exit();
    }

    // Register user
    $stmt = $db->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $eventId])) {
        echo json_encode(['success' => true, 'message' => 'Successfully registered for the event']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'An error occurred during registration']);
}
?>
