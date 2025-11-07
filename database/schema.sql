-- Student Event Management System Database Schema
-- Drop existing database if exists
DROP DATABASE IF EXISTS event_management;
CREATE DATABASE event_management;
USE event_management;

-- Users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    contact_number VARCHAR(20),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events table
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    organizer VARCHAR(100) NOT NULL,
    max_participants INT DEFAULT 100,
    category VARCHAR(50),
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_event_date (event_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Registrations table
CREATE TABLE registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    registration_status ENUM('registered', 'attended', 'cancelled') DEFAULT 'registered',
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (user_id, event_id),
    INDEX idx_user_id (user_id),
    INDEX idx_event_id (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, student_id, contact_number, is_admin) 
VALUES ('Admin User', 'admin@university.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN001', '1234567890', 1);

-- Insert sample events
INSERT INTO events (title, description, event_date, event_time, venue, organizer, max_participants, category, created_by) VALUES
('Web Development Workshop', 'Learn modern web development techniques including HTML5, CSS3, and JavaScript frameworks.', '2025-11-15', '14:00:00', 'Computer Lab A', 'CS Department', 50, 'Workshop', 1),
('Annual Hackathon 2025', 'A 24-hour coding challenge to build innovative solutions for real-world problems.', '2025-11-20', '09:00:00', 'Innovation Hub', 'Tech Society', 100, 'Hackathon', 1),
('AI & Machine Learning Seminar', 'Expert talks on the latest trends in artificial intelligence and machine learning.', '2025-11-25', '10:00:00', 'Auditorium', 'Research Center', 200, 'Seminar', 1),
('Mobile App Development Bootcamp', 'Intensive training on Android and iOS app development using modern frameworks.', '2025-12-01', '13:00:00', 'Computer Lab B', 'IT Department', 40, 'Bootcamp', 1),
('Cybersecurity Conference', 'Learn about network security, ethical hacking, and data protection strategies.', '2025-12-05', '11:00:00', 'Conference Hall', 'Security Club', 75, 'Conference', 1);
