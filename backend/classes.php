<?php
/**
 * Classes CRUD Handler
 * 
 * Manages class scheduling, retrieval, update, and deletion with validation.
 */

require_once '../config/db.php';

/**
 * Create a new class
 * 
 * @param int $courseId Course ID
 * @param string $classDate Class date (YYYY-MM-DD)
 * @param string $startTime Start time (HH:MM:SS)
 * @param string $endTime End time (HH:MM:SS)
 * @param string $location Class location
 * @return array ['success' => bool, 'id' => int|null, 'message' => string]
 */
function createClass($courseId, $classDate, $startTime, $endTime, $location) {
    global $conn;
    
    // Validate inputs
    if (empty($courseId) || empty($classDate) || empty($startTime) || empty($endTime)) {
        return ['success' => false, 'id' => null, 'message' => 'All required fields must be filled.'];
    }
    
    $location = trim($location ?? '');
    
    if (strlen($location) > 150) {
        return ['success' => false, 'id' => null, 'message' => 'Location cannot exceed 150 characters.'];
    }
    
    // Validate date and times
    if (!strtotime($classDate)) {
        return ['success' => false, 'id' => null, 'message' => 'Invalid date format. Use YYYY-MM-DD.'];
    }
    
    if (!strtotime($startTime) || !strtotime($endTime)) {
        return ['success' => false, 'id' => null, 'message' => 'Invalid time format. Use HH:MM:SS.'];
    }
    
    if (strtotime($endTime) <= strtotime($startTime)) {
        return ['success' => false, 'id' => null, 'message' => 'End time must be after start time.'];
    }
    
    // Verify course exists
    $stmt = executeQuery($conn, "SELECT id, start_date, end_date FROM courses WHERE id = ?", [$courseId], 'i');
    $course = fetchOne($stmt);
    
    if (!$course) {
        return ['success' => false, 'id' => null, 'message' => 'Selected course does not exist.'];
    }
    
    // Verify class date is within course date range
    if (strtotime($classDate) < strtotime($course['start_date']) || strtotime($classDate) > strtotime($course['end_date'])) {
        return ['success' => false, 'id' => null, 'message' => 'Class date must be within course date range.'];
    }
    
    // Insert class
    $stmt = executeQuery(
        $conn,
        "INSERT INTO classes (course_id, class_date, start_time, end_time, location) VALUES (?, ?, ?, ?, ?)",
        [$courseId, $classDate, $startTime, $endTime, $location],
        'issss'
    );
    
    if ($stmt) {
        return ['success' => true, 'id' => getLastInsertId($conn), 'message' => 'Class created successfully.'];
    } else {
        return ['success' => false, 'id' => null, 'message' => 'Failed to create class.'];
    }
}

/**
 * Get all classes with course details
 * 
 * @return array List of classes
 */
function getAllClasses() {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT cl.id, cl.course_id, cl.class_date, cl.start_time, cl.end_time, cl.location, cl.created_at, c.title as course_title
         FROM classes cl
         JOIN courses c ON cl.course_id = c.id
         ORDER BY cl.class_date DESC, cl.start_time ASC"
    );
    
    return fetchAll($stmt);
}

/**
 * Get classes for a specific course
 * 
 * @param int $courseId Course ID
 * @return array List of classes
 */
function getClassesByCourse($courseId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT cl.id, cl.course_id, cl.class_date, cl.start_time, cl.end_time, cl.location, cl.created_at, c.title as course_title
         FROM classes cl
         JOIN courses c ON cl.course_id = c.id
         WHERE cl.course_id = ?
         ORDER BY cl.class_date ASC, cl.start_time ASC",
        [$courseId],
        'i'
    );
    
    return fetchAll($stmt);
}

/**
 * Get class by ID
 * 
 * @param int $classId Class ID
 * @return array|null Class data or null
 */
function getClassById($classId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT cl.id, cl.course_id, cl.class_date, cl.start_time, cl.end_time, cl.location, cl.created_at, c.title as course_title
         FROM classes cl
         JOIN courses c ON cl.course_id = c.id
         WHERE cl.id = ?",
        [$classId],
        'i'
    );
    
    return fetchOne($stmt);
}

/**
 * Update class
 * 
 * @param int $classId Class ID
 * @param int $courseId Course ID
 * @param string $classDate Class date (YYYY-MM-DD)
 * @param string $startTime Start time (HH:MM:SS)
 * @param string $endTime End time (HH:MM:SS)
 * @param string $location Class location
 * @return array ['success' => bool, 'message' => string]
 */
function updateClass($classId, $courseId, $classDate, $startTime, $endTime, $location) {
    global $conn;
    
    // Validate inputs
    if (empty($classId) || empty($courseId) || empty($classDate) || empty($startTime) || empty($endTime)) {
        return ['success' => false, 'message' => 'All required fields must be filled.'];
    }
    
    $location = trim($location ?? '');
    
    if (strlen($location) > 150) {
        return ['success' => false, 'message' => 'Location cannot exceed 150 characters.'];
    }
    
    // Validate date and times
    if (!strtotime($classDate) || !strtotime($startTime) || !strtotime($endTime)) {
        return ['success' => false, 'message' => 'Invalid date or time format.'];
    }
    
    if (strtotime($endTime) <= strtotime($startTime)) {
        return ['success' => false, 'message' => 'End time must be after start time.'];
    }
    
    // Verify course exists and get date range
    $stmt = executeQuery($conn, "SELECT id, start_date, end_date FROM courses WHERE id = ?", [$courseId], 'i');
    $course = fetchOne($stmt);
    
    if (!$course) {
        return ['success' => false, 'message' => 'Selected course does not exist.'];
    }
    
    // Verify class date is within course date range
    if (strtotime($classDate) < strtotime($course['start_date']) || strtotime($classDate) > strtotime($course['end_date'])) {
        return ['success' => false, 'message' => 'Class date must be within course date range.'];
    }
    
    // Update class
    $stmt = executeQuery(
        $conn,
        "UPDATE classes SET course_id = ?, class_date = ?, start_time = ?, end_time = ?, location = ? WHERE id = ?",
        [$courseId, $classDate, $startTime, $endTime, $location, $classId],
        'issssi'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Class updated successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to update class.'];
    }
}

/**
 * Delete class
 * 
 * @param int $classId Class ID
 * @return array ['success' => bool, 'message' => string]
 */
function deleteClass($classId) {
    global $conn;
    
    if (empty($classId)) {
        return ['success' => false, 'message' => 'Class ID is required.'];
    }
    
    $stmt = executeQuery($conn, "DELETE FROM classes WHERE id = ?", [$classId], 'i');
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Class deleted successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete class.'];
    }
}

/**
 * Get classes by date range
 * 
 * @param string $startDate Start date (YYYY-MM-DD)
 * @param string $endDate End date (YYYY-MM-DD)
 * @return array List of classes within date range
 */
function getClassesByDateRange($startDate, $endDate) {
    global $conn;
    
    if (!strtotime($startDate) || !strtotime($endDate)) {
        return [];
    }
    
    $stmt = executeQuery(
        $conn,
        "SELECT cl.id, cl.course_id, cl.class_date, cl.start_time, cl.end_time, cl.location, cl.created_at, c.title as course_title
         FROM classes cl
         JOIN courses c ON cl.course_id = c.id
         WHERE cl.class_date >= ? AND cl.class_date <= ?
         ORDER BY cl.class_date ASC, cl.start_time ASC",
        [$startDate, $endDate],
        'ss'
    );
    
    return fetchAll($stmt);
}
