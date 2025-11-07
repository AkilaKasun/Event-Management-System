<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get event ID
$eventId = intval($_GET['id'] ?? 0);

if (!$eventId) {
    header('Location: ' . BASE_URL . '/events/index.php');
    exit();
}

// Get event details
$stmt = $db->prepare("SELECT e.*, u.name as creator_name,
                      (SELECT COUNT(*) FROM registrations WHERE event_id = e.event_id AND registration_status = 'registered') as registered_count
                      FROM events e 
                      LEFT JOIN users u ON e.created_by = u.user_id 
                      WHERE e.event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: ' . BASE_URL . '/events/index.php');
    exit();
}

// Check if user is already registered
$isRegistered = false;
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$_SESSION['user_id'], $eventId]);
    $isRegistered = $stmt->fetch() !== false;
}

$spotsLeft = $event['max_participants'] - $event['registered_count'];
$isFullyBooked = $spotsLeft <= 0;

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && !$isRegistered && !$isFullyBooked) {
    $stmt = $db->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $eventId])) {
        setFlashMessage('Successfully registered for the event!', 'success');
        header('Location: ' . BASE_URL . "/events/details.php?id=$eventId");
        exit();
    } else {
        setFlashMessage('Registration failed. Please try again.', 'error');
    }
}

// Get participants (if admin or event creator)
$participants = [];
if (isAdmin() || (isLoggedIn() && $_SESSION['user_id'] == $event['created_by'])) {
    $stmt = $db->prepare("SELECT u.name, u.email, u.student_id, u.contact_number, r.timestamp, r.registration_status
                          FROM registrations r
                          JOIN users u ON r.user_id = u.user_id
                          WHERE r.event_id = ?
                          ORDER BY r.timestamp DESC");
    $stmt->execute([$eventId]);
    $participants = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - Event Details</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-outline btn-sm mb-3">← Back to Events</a>

        <div class="grid grid-2" style="gap: 2rem;">
            <!-- Event Details -->
            <div>
                <div class="card">
                    <div class="card-header">
                        <h1 class="card-title" style="font-size: 1.75rem;"><?php echo htmlspecialchars($event['title']); ?></h1>
                        <span class="badge badge-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                        <span class="badge badge-<?php echo $event['status'] === 'upcoming' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($event['status']); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h3>Description</h3>
                        <p style="line-height: 1.8; margin-bottom: 1.5rem;"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

                        <h3>Event Information</h3>
                        <div style="background-color: var(--light-color); padding: 1.5rem; border-radius: 0.375rem;">
                            <p style="margin-bottom: 0.75rem;">
                                <strong>📅 Date:</strong> <?php echo formatDate($event['event_date']); ?>
                            </p>
                            <p style="margin-bottom: 0.75rem;">
                                <strong>🕒 Time:</strong> <?php echo formatTime($event['event_time']); ?>
                            </p>
                            <p style="margin-bottom: 0.75rem;">
                                <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                            </p>
                            <p style="margin-bottom: 0.75rem;">
                                <strong>👥 Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?>
                            </p>
                            <p style="margin-bottom: 0.75rem;">
                                <strong>📊 Capacity:</strong> <?php echo $event['max_participants']; ?> participants
                            </p>
                            <p>
                                <strong>✅ Available Spots:</strong> 
                                <span class="<?php echo $isFullyBooked ? 'badge badge-danger' : 'badge badge-success'; ?>">
                                    <?php echo $isFullyBooked ? 'Fully Booked' : "$spotsLeft spots remaining"; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Section -->
            <div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Registration</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!isLoggedIn()): ?>
                            <div class="alert alert-info">
                                Please <a href="<?php echo BASE_URL; ?>/auth/login.php">login</a> or <a href="<?php echo BASE_URL; ?>/auth/register.php">register</a> to sign up for this event.
                            </div>
                        <?php elseif ($isRegistered): ?>
                            <div class="alert alert-success">
                                ✅ You are registered for this event!
                            </div>
                            <p>We look forward to seeing you at the event.</p>
                        <?php elseif ($isFullyBooked): ?>
                            <div class="alert alert-error">
                                ❌ This event is fully booked. No spots available.
                            </div>
                        <?php elseif ($event['status'] !== 'upcoming'): ?>
                            <div class="alert alert-warning">
                                ⚠️ Registration is closed for this event.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success">
                                Spots available! Register now to secure your place.
                            </div>
                            <form id="eventRegistrationForm" method="POST" action="">
                                <input type="hidden" id="event_id" name="event_id" value="<?php echo $eventId; ?>">
                                
                                <div style="background-color: var(--light-color); padding: 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                                    <p style="margin-bottom: 0;"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Register for Event</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Admin Actions -->
                <?php if (isAdmin()): ?>
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Admin Actions</h3>
                    </div>
                    <div class="card-body">
                        <a href="<?php echo BASE_URL; ?>/admin/events/edit.php?id=<?php echo $eventId; ?>" class="btn btn-primary btn-sm btn-block">Edit Event</a>
                        <a href="<?php echo BASE_URL; ?>/admin/events/delete.php?id=<?php echo $eventId; ?>" 
                           class="btn btn-danger btn-sm btn-block mt-2" 
                           onclick="return confirmDelete('Are you sure you want to delete this event?')">Delete Event</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Participants List (Admin/Creator Only) -->
        <?php if (count($participants) > 0): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Registered Participants (<?php echo count($participants); ?>)</h3>
            </div>
            <div class="card-body">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Student ID</th>
                                <th>Contact</th>
                                <th>Registered On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($participant['name']); ?></td>
                                <td><?php echo htmlspecialchars($participant['email']); ?></td>
                                <td><?php echo htmlspecialchars($participant['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($participant['contact_number']); ?></td>
                                <td><?php echo formatDate($participant['timestamp']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $participant['registration_status'] === 'registered' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($participant['registration_status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
