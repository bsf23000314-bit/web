<?php
/**
 * User Enrollments Handler
 * 
 * Manages user enrollment in courses and classes
 */

require_once '../config/db.php';

/**
 * Enroll user in a course
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return array ['success' => bool, 'message' => string]
 */
function enrollCourse($userId, $courseId) {
    global $conn;
    
    if (empty($userId) || empty($courseId)) {
        return ['success' => false, 'message' => 'User ID and Course ID are required.'];
    }
    
    // Check if already enrolled
    $stmt = executeQuery(
        $conn,
        "SELECT id FROM user_enrollments WHERE user_id = ? AND course_id = ?",
        [$userId, $courseId],
        'ii'
    );
    
    if ($stmt && $stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Already enrolled in this course.'];
    }
    
    // Insert enrollment
    $stmt = executeQuery(
        $conn,
        "INSERT INTO user_enrollments (user_id, course_id) VALUES (?, ?)",
        [$userId, $courseId],
        'ii'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Successfully enrolled in course.'];
    } else {
        return ['success' => false, 'message' => 'Failed to enroll in course.'];
    }
}

/**
 * Unenroll user from a course
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return array ['success' => bool, 'message' => string]
 */
function unenrollCourse($userId, $courseId) {
    global $conn;
    
    if (empty($userId) || empty($courseId)) {
        return ['success' => false, 'message' => 'User ID and Course ID are required.'];
    }
    
    $stmt = executeQuery(
        $conn,
        "DELETE FROM user_enrollments WHERE user_id = ? AND course_id = ?",
        [$userId, $courseId],
        'ii'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Successfully unenrolled from course.'];
    } else {
        return ['success' => false, 'message' => 'Failed to unenroll from course.'];
    }
}

/**
 * Get user's enrolled courses
 * 
 * @param int $userId User ID
 * @return array List of enrolled courses
 */
function getUserEnrolledCourses($userId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         JOIN user_enrollments ue ON c.id = ue.course_id
         WHERE ue.user_id = ?
         ORDER BY c.start_date DESC",
        [$userId],
        'i'
    );
    
    return fetchAll($stmt);
}

/**
 * Check if user is enrolled in course
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return bool True if enrolled
 */
function isUserEnrolled($userId, $courseId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT id FROM user_enrollments WHERE user_id = ? AND course_id = ?",
        [$userId, $courseId],
        'ii'
    );
    
    return $stmt && $stmt->get_result()->num_rows > 0;
}

/**
 * Get enrollments for a course
 * 
 * @param int $courseId Course ID
 * @return array List of enrolled users
 */
function getCourseEnrollments($courseId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT u.id, u.name, u.email, ue.created_at as enrolled_date
         FROM users u
         JOIN user_enrollments ue ON u.id = ue.user_id
         WHERE ue.course_id = ?
         ORDER BY ue.created_at DESC",
        [$courseId],
        'i'
    );
    
    return fetchAll($stmt);
}

/**
 * Get courses available for user to enroll
 * 
 * @param int $userId User ID
 * @return array List of available courses
 */
function getAvailableCoursesForUser($userId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         WHERE c.id NOT IN (
            SELECT course_id FROM user_enrollments WHERE user_id = ?
         )
         ORDER BY c.start_date DESC",
        [$userId],
        'i'
    );
    
    return fetchAll($stmt);
}
