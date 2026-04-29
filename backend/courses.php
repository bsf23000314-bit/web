<?php
/**
 * Courses CRUD Handler
 * 
 * Manages course creation, retrieval, update, deletion, and searching with validation.
 */

require_once '../config/db.php';

/**
 * Create a new course
 * 
 * @param int $subjectId Subject ID
 * @param string $title Course title
 * @param string $description Course description
 * @param string $instructor Instructor name
 * @param string $startDate Start date (YYYY-MM-DD)
 * @param string $endDate End date (YYYY-MM-DD)
 * @return array ['success' => bool, 'id' => int|null, 'message' => string]
 */
function createCourse($subjectId, $title, $description, $instructor, $startDate, $endDate) {
    global $conn;
    
    // Validate inputs
    if (empty($subjectId) || empty($title) || empty($instructor) || empty($startDate) || empty($endDate)) {
        return ['success' => false, 'id' => null, 'message' => 'All required fields must be filled.'];
    }
    
    $title = trim($title);
    $description = trim($description ?? '');
    $instructor = trim($instructor);
    
    if (strlen($title) > 150) {
        return ['success' => false, 'id' => null, 'message' => 'Course title cannot exceed 150 characters.'];
    }
    
    if (strlen($instructor) > 100) {
        return ['success' => false, 'id' => null, 'message' => 'Instructor name cannot exceed 100 characters.'];
    }
    
    // Validate dates
    if (!strtotime($startDate) || !strtotime($endDate)) {
        return ['success' => false, 'id' => null, 'message' => 'Invalid date format. Use YYYY-MM-DD.'];
    }
    
    if (strtotime($endDate) <= strtotime($startDate)) {
        return ['success' => false, 'id' => null, 'message' => 'End date must be after start date.'];
    }
    
    // Verify subject exists
    $stmt = executeQuery($conn, "SELECT id FROM subjects WHERE id = ?", [$subjectId], 'i');
    if (!$stmt || $stmt->get_result()->num_rows === 0) {
        return ['success' => false, 'id' => null, 'message' => 'Selected subject does not exist.'];
    }
    
    // Insert course
    $stmt = executeQuery(
        $conn,
        "INSERT INTO courses (subject_id, title, description, instructor, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?)",
        [$subjectId, $title, $description, $instructor, $startDate, $endDate],
        'isssss'
    );
    
    if ($stmt) {
        return ['success' => true, 'id' => getLastInsertId($conn), 'message' => 'Course created successfully.'];
    } else {
        return ['success' => false, 'id' => null, 'message' => 'Failed to create course.'];
    }
}

/**
 * Get all courses with subject names
 * 
 * @return array List of courses
 */
function getAllCourses() {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         ORDER BY c.start_date DESC"
    );
    
    return fetchAll($stmt);
}

/**
 * Get course by ID
 * 
 * @param int $courseId Course ID
 * @return array|null Course data or null
 */
function getCourseById($courseId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.subject_id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         WHERE c.id = ?",
        [$courseId],
        'i'
    );
    
    return fetchOne($stmt);
}

/**
 * Update course
 * 
 * @param int $courseId Course ID
 * @param int $subjectId Subject ID
 * @param string $title Course title
 * @param string $description Course description
 * @param string $instructor Instructor name
 * @param string $startDate Start date (YYYY-MM-DD)
 * @param string $endDate End date (YYYY-MM-DD)
 * @return array ['success' => bool, 'message' => string]
 */
function updateCourse($courseId, $subjectId, $title, $description, $instructor, $startDate, $endDate) {
    global $conn;
    
    // Validate inputs
    if (empty($courseId) || empty($subjectId) || empty($title) || empty($instructor) || empty($startDate) || empty($endDate)) {
        return ['success' => false, 'message' => 'All required fields must be filled.'];
    }
    
    $title = trim($title);
    $description = trim($description ?? '');
    $instructor = trim($instructor);
    
    if (strlen($title) > 150 || strlen($instructor) > 100) {
        return ['success' => false, 'message' => 'Field length exceeded.'];
    }
    
    // Validate dates
    if (!strtotime($startDate) || !strtotime($endDate) || strtotime($endDate) <= strtotime($startDate)) {
        return ['success' => false, 'message' => 'Invalid date format or end date before start date.'];
    }
    
    // Verify subject exists
    $stmt = executeQuery($conn, "SELECT id FROM subjects WHERE id = ?", [$subjectId], 'i');
    if (!$stmt || $stmt->get_result()->num_rows === 0) {
        return ['success' => false, 'message' => 'Selected subject does not exist.'];
    }
    
    // Update course
    $stmt = executeQuery(
        $conn,
        "UPDATE courses SET subject_id = ?, title = ?, description = ?, instructor = ?, start_date = ?, end_date = ? WHERE id = ?",
        [$subjectId, $title, $description, $instructor, $startDate, $endDate, $courseId],
        'isssssi'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Course updated successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to update course.'];
    }
}

/**
 * Delete course
 * 
 * @param int $courseId Course ID
 * @return array ['success' => bool, 'message' => string]
 */
function deleteCourse($courseId) {
    global $conn;
    
    if (empty($courseId)) {
        return ['success' => false, 'message' => 'Course ID is required.'];
    }
    
    $stmt = executeQuery($conn, "DELETE FROM courses WHERE id = ?", [$courseId], 'i');
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Course deleted successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete course.'];
    }
}

/**
 * Search courses by name/title
 * 
 * @param string $searchTerm Search term
 * @return array List of matching courses
 */
function searchCourses($searchTerm) {
    global $conn;
    
    $searchTerm = '%' . $searchTerm . '%';
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         WHERE c.title LIKE ? OR c.description LIKE ?
         ORDER BY c.start_date DESC",
        [$searchTerm, $searchTerm],
        'ss'
    );
    
    return fetchAll($stmt);
}

/**
 * Filter courses by subject
 * 
 * @param int $subjectId Subject ID
 * @return array List of courses in subject
 */
function filterCoursesBySubject($subjectId) {
    global $conn;
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         WHERE c.subject_id = ?
         ORDER BY c.start_date DESC",
        [$subjectId],
        'i'
    );
    
    return fetchAll($stmt);
}

/**
 * Search courses by date range
 * 
 * @param string $startDate Start date (YYYY-MM-DD)
 * @param string $endDate End date (YYYY-MM-DD)
 * @return array List of courses within date range
 */
function searchCoursesByDateRange($startDate, $endDate) {
    global $conn;
    
    // Validate dates
    if (!strtotime($startDate) || !strtotime($endDate)) {
        return [];
    }
    
    $stmt = executeQuery(
        $conn,
        "SELECT c.id, c.title, c.description, c.instructor, c.start_date, c.end_date, c.created_at, s.name as subject_name
         FROM courses c
         JOIN subjects s ON c.subject_id = s.id
         WHERE c.start_date >= ? AND c.end_date <= ?
         ORDER BY c.start_date ASC",
        [$startDate, $endDate],
        'ss'
    );
    
    return fetchAll($stmt);
}
