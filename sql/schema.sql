-- Database: course_management
-- Schema for Online Course Management System

CREATE DATABASE IF NOT EXISTS course_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_management;

-- Users table stores admins and regular users
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Subjects table is normalized and referenced by courses
CREATE TABLE IF NOT EXISTS subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Classes table represents scheduled classes for courses
-- Courses table references subjects and includes metadata
CREATE TABLE IF NOT EXISTS courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    instructor VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Classes table represents scheduled classes for courses
CREATE TABLE IF NOT EXISTS classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    class_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(150) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- User Enrollments table for users to enroll/drop courses
CREATE TABLE IF NOT EXISTS user_enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Seed default admin and sample entities
INSERT INTO users (name, email, password, role)
VALUES
('Admin User', 'admin@example.com', '$2y$10$D7WxqzVvvYBqgHqYnWHpJe6xNYcT0vN.y5Q0Hdfb5F8SIPy/Eaz7O', 'admin');

INSERT INTO subjects (name, description)
VALUES
('Mathematics', 'Fundamental mathematics concepts and applied problem solving.'),
('Computer Science', 'Algorithms, programming, and systems design fundamentals.');

INSERT INTO courses (subject_id, title, description, instructor, start_date, end_date)
VALUES
(1, 'Algebra Essentials', 'Foundations of algebra for academic success.', 'Jane Doe', '2026-05-05', '2026-06-30'),
(2, 'Intro to Web Development', 'Beginner-friendly web development course using HTML, CSS, and JavaScript.', 'John Smith', '2026-05-10', '2026-07-10');

INSERT INTO classes (course_id, class_date, start_time, end_time, location)
VALUES
(1, '2026-05-06', '09:00:00', '11:00:00', 'Room 101'),
(2, '2026-05-11', '13:00:00', '15:00:00', 'Lab A');
