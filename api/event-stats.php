<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

$database = new Database();
$db = $database->getConnection();

$eventId = intval($_GET['id'] ?? 0);

if (!$eventId) {
    echo json_encode(['success' => false, 'message' => 'Invalid event ID']);
    exit();
}

try {
    // Get event details
    $stmt = $db->prepare("SELECT * FROM events WHERE event_id = ?");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
        exit();
    }

    // Get registration count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM registrations WHERE event_id = ? AND registration_status = 'registered'");
    $stmt->execute([$eventId]);
    $totalRegistrations = $stmt->fetch()['total'];

    // Get attendance count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM registrations WHERE event_id = ? AND registration_status = 'attended'");
    $stmt->execute([$eventId]);
    $attendedCount = $stmt->fetch()['total'];

    $spotsLeft = $event['max_participants'] - $totalRegistrations;
    $attendanceRate = $totalRegistrations > 0 ? round(($attendedCount / $totalRegistrations) * 100) : 0;

    echo json_encode([
        'success' => true,
        'stats' => [
            'total_registrations' => $totalRegistrations,
            'spots_left' => max(0, $spotsLeft),
            'attendance_rate' => $attendanceRate,
            'max_participants' => $event['max_participants']
        ]
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching statistics.'
    ]);
}
?>
