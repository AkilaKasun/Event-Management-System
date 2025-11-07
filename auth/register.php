<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    // Sanitize input
    $formData = [
        'name' => sanitizeInput($_POST['name'] ?? ''),
        'email' => sanitizeInput($_POST['email'] ?? ''),
        'student_id' => sanitizeInput($_POST['student_id'] ?? ''),
        'contact_number' => sanitizeInput($_POST['contact_number'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? ''
    ];

    // Validation
    if (empty($formData['name'])) {
        $errors[] = 'Name is required';
    }

    if (empty($formData['email'])) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($formData['student_id'])) {
        $errors[] = 'Student ID is required';
    }

    if (empty($formData['contact_number'])) {
        $errors[] = 'Contact number is required';
    }

    if (empty($formData['password'])) {
        $errors[] = 'Password is required';
    } elseif (strlen($formData['password']) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    if ($formData['password'] !== $formData['confirm_password']) {
        $errors[] = 'Passwords do not match';
    }

    // Check if email or student ID already exists
    if (empty($errors)) {
        $stmt = $db->prepare("SELECT user_id FROM users WHERE email = ? OR student_id = ?");
        $stmt->execute([$formData['email'], $formData['student_id']]);
        
        if ($stmt->fetch()) {
            $errors[] = 'Email or Student ID already registered';
        }
    }

    // Insert user if no errors
    if (empty($errors)) {
        $hashedPassword = password_hash($formData['password'], PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (name, email, student_id, contact_number, password) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([
            $formData['name'],
            $formData['email'],
            $formData['student_id'],
            $formData['contact_number'],
            $hashedPassword
        ])) {
            setFlashMessage('Registration successful! Please login.', 'success');
            header('Location: ' . BASE_URL . '/auth/login.php');
            exit();
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Event Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="container py-5">
        <div style="max-width: 500px; margin: 0 auto;">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Create Your Account</h2>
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

                    <form id="registrationForm" method="POST" action="">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['name'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="student_id" class="form-label">Student ID *</label>
                            <input type="text" id="student_id" name="student_id" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['student_id'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="contact_number" class="form-label">Contact Number *</label>
                            <input type="tel" id="contact_number" name="contact_number" class="form-control" 
                                   value="<?php echo htmlspecialchars($formData['contact_number'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                            <small class="form-text">Minimum 6 characters</small>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>

                    <p class="text-center mt-3">
                        Already have an account? <a href="<?php echo BASE_URL; ?>/auth/login.php">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
