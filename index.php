<?php
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get upcoming events count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM events WHERE status = 'upcoming'");
$stmt->execute();
$upcomingEvents = $stmt->fetch()['total'];

// Get total users count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$stmt->execute();
$totalUsers = $stmt->fetch()['total'];

// Get total registrations
$stmt = $db->prepare("SELECT COUNT(*) as total FROM registrations WHERE registration_status = 'registered'");
$stmt->execute();
$totalRegistrations = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Event Management System</title>
    <!-- Preload hero images for better performance -->
    <link rel="preload" as="image" href="<?php echo BASE_URL; ?>/assets/images/Event-Management-900x600.jpg">
    <link rel="preload" as="image" href="<?php echo BASE_URL; ?>/assets/images/event-management-concept-business-woman-hand-holding-event-management-icon-on-virtual-screen-photo.jpg">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- Hero Section with Slider -->
    <section class="hero-slider">
        <div class="slider-container">
            <!-- Slide 1 -->
            <div class="slide active">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="container">
                        <h1 class="slide-title">Student Event Management System</h1>
                        <p class="slide-text">Discover, Register, and Manage Campus Events Seamlessly</p>
                        <div class="flex justify-center gap-2" style="justify-content: center;">
                            <?php if (isLoggedIn()): ?>
                                <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-primary">Browse Events</a>
                                <a href="<?php echo BASE_URL; ?>/events/my-events.php" class="btn btn-outline" style="color: white; border-color: white;">My Events</a>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary">Get Started</a>
                                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="btn btn-outline" style="color: white; border-color: white;">Login</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="container">
                        <h1 class="slide-title">🎯 Join Exciting Campus Events</h1>
                        <p class="slide-text">Workshops, Hackathons, Seminars & More</p>
                        <div class="flex justify-center gap-2" style="justify-content: center;">
                            <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-primary">Explore Events</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="container">
                        <h1 class="slide-title">📚 Build Your Skills</h1>
                        <p class="slide-text">Learn from Industry Experts and Peers</p>
                        <div class="flex justify-center gap-2" style="justify-content: center;">
                            <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary">Register Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="slide">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="container">
                        <h1 class="slide-title">🤝 Network & Collaborate</h1>
                        <p class="slide-text">Connect with Students Across Campus</p>
                        <div class="flex justify-center gap-2" style="justify-content: center;">
                            <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-primary">View All Events</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Navigation -->
        <button class="slider-nav prev" onclick="moveSlide(-1)">❮</button>
        <button class="slider-nav next" onclick="moveSlide(1)">❯</button>

        <!-- Slider Dots -->
        <div class="slider-dots">
            <span class="dot active" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
            <span class="dot" onclick="currentSlide(4)"></span>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Why Choose Our Platform?</h2>
            <div class="grid grid-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="card-title">📅 Easy Event Discovery</h3>
                        <p class="card-text">Browse and search through various academic and extracurricular events happening on campus.</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="card-title">✅ Quick Registration</h3>
                        <p class="card-text">Register for events with just a few clicks and receive instant confirmation.</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="card-title">📊 Track Participation</h3>
                        <p class="card-text">Keep track of your registered events and participation history.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5" style="background-color: var(--white);">
        <div class="container">
            <h2 class="text-center mb-4">Platform Statistics</h2>
            <div class="grid grid-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h2 style="color: var(--primary-color); font-size: 3rem; margin-bottom: 0.5rem;"><?php echo $upcomingEvents; ?></h2>
                        <p style="color: var(--text-light); font-weight: 500;">Upcoming Events</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h2 style="color: var(--secondary-color); font-size: 3rem; margin-bottom: 0.5rem;"><?php echo $totalUsers; ?></h2>
                        <p style="color: var(--text-light); font-weight: 500;">Registered Students</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <h2 style="color: var(--warning-color); font-size: 3rem; margin-bottom: 0.5rem;"><?php echo $totalRegistrations; ?></h2>
                        <p style="color: var(--text-light); font-weight: 500;">Total Registrations</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Events Section -->
    <section class="py-5">
        <div class="container">
            <div class="flex justify-between items-center mb-4">
                <h2>Featured Events</h2>
                <a href="<?php echo BASE_URL; ?>/events/index.php" class="btn btn-primary btn-sm">View All Events</a>
            </div>
            
            <?php
            // Get featured upcoming events
            $stmt = $db->prepare("SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date ASC LIMIT 3");
            $stmt->execute();
            $featuredEvents = $stmt->fetchAll();
            ?>

            <?php if (count($featuredEvents) > 0): ?>
                <div class="grid grid-3">
                    <?php foreach ($featuredEvents as $event): ?>
                        <div class="card event-card" data-category="<?php echo htmlspecialchars($event['category']); ?>">
                            <div class="card-header">
                                <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                                <span class="badge badge-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                            </div>
                            <div class="card-body">
                                <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📅 Date:</strong> <?php echo formatDate($event['event_date']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>🕒 Time:</strong> <?php echo formatTime($event['event_time']); ?>
                                </p>
                                <p style="margin-bottom: 0.5rem;">
                                    <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php echo BASE_URL; ?>/events/details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm btn-block">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No upcoming events available at the moment. Check back soon!
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Call to Action -->
    <?php if (!isLoggedIn()): ?>
    <section class="py-5" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
        <div class="container text-center">
            <h2 style="color: white; margin-bottom: 1rem;">Ready to Get Started?</h2>
            <p style="font-size: 1.125rem; margin-bottom: 2rem; opacity: 0.9;">Join hundreds of students already using our platform to manage their event participation.</p>
            <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary" style="background-color: white; color: var(--primary-color);">Create Your Account</a>
        </div>
    </section>
    <?php endif; ?>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
