<?php
/**
 * Subjects CRUD Handler
 * 
 * Manages subject creation, retrieval, update, and deletion with validation.
 */

require_once '../config/db.php';

/**
 * Create a new subject
 * 
 * @param string $name Subject name
 * @param string $description Subject description
 * @return array ['success' => bool, 'id' => int|null, 'message' => string]
 */
function createSubject($name, $description) {
    global $conn;
    
    // Validate inputs
    if (empty($name)) {
        return ['success' => false, 'id' => null, 'message' => 'Subject name is required.'];
    }
    
    $name = trim($name);
    $description = trim($description ?? '');
    
    if (strlen($name) > 100) {
        return ['success' => false, 'id' => null, 'message' => 'Subject name cannot exceed 100 characters.'];
    }
    
    // Check if subject name already exists
    $stmt = executeQuery($conn, "SELECT id FROM subjects WHERE name = ?", [$name], 's');
    if ($stmt && $stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'id' => null, 'message' => 'Subject name already exists.'];
    }
    
    // Insert subject
    $stmt = executeQuery(
        $conn,
        "INSERT INTO subjects (name, description) VALUES (?, ?)",
        [$name, $description],
        'ss'
    );
    
    if ($stmt) {
        return ['success' => true, 'id' => getLastInsertId($conn), 'message' => 'Subject created successfully.'];
    } else {
        return ['success' => false, 'id' => null, 'message' => 'Failed to create subject.'];
    }
}

/**
 * Get all subjects
 * 
 * @return array List of subjects
 */
function getAllSubjects() {
    global $conn;
    
    $stmt = executeQuery($conn, "SELECT id, name, description, created_at FROM subjects ORDER BY name ASC");
    return fetchAll($stmt);
}

/**
 * Get subject by ID
 * 
 * @param int $subjectId Subject ID
 * @return array|null Subject data or null
 */
function getSubjectById($subjectId) {
    global $conn;
    
    $stmt = executeQuery($conn, "SELECT id, name, description, created_at FROM subjects WHERE id = ?", [$subjectId], 'i');
    return fetchOne($stmt);
}

/**
 * Update subject
 * 
 * @param int $subjectId Subject ID
 * @param string $name Subject name
 * @param string $description Subject description
 * @return array ['success' => bool, 'message' => string]
 */
function updateSubject($subjectId, $name, $description) {
    global $conn;
    
    // Validate inputs
    if (empty($subjectId) || empty($name)) {
        return ['success' => false, 'message' => 'Subject ID and name are required.'];
    }
    
    $name = trim($name);
    $description = trim($description ?? '');
    
    if (strlen($name) > 100) {
        return ['success' => false, 'message' => 'Subject name cannot exceed 100 characters.'];
    }
    
    // Check if name already exists (excluding current subject)
    $stmt = executeQuery($conn, "SELECT id FROM subjects WHERE name = ? AND id != ?", [$name, $subjectId], 'si');
    if ($stmt && $stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Subject name already exists.'];
    }
    
    // Update subject
    $stmt = executeQuery(
        $conn,
        "UPDATE subjects SET name = ?, description = ? WHERE id = ?",
        [$name, $description, $subjectId],
        'ssi'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Subject updated successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to update subject.'];
    }
}

/**
 * Delete subject
 * 
 * @param int $subjectId Subject ID
 * @return array ['success' => bool, 'message' => string]
 */
function deleteSubject($subjectId) {
    global $conn;
    
    if (empty($subjectId)) {
        return ['success' => false, 'message' => 'Subject ID is required.'];
    }
    
    // Check if subject has courses
    $stmt = executeQuery($conn, "SELECT COUNT(*) as count FROM courses WHERE subject_id = ?", [$subjectId], 'i');
    $result = fetchOne($stmt);
    
    if ($result['count'] > 0) {
        return ['success' => false, 'message' => 'Cannot delete subject with associated courses.'];
    }
    
    // Delete subject
    $stmt = executeQuery($conn, "DELETE FROM subjects WHERE id = ?", [$subjectId], 'i');
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Subject deleted successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete subject.'];
    }
}

/**
 * Search subjects by name
 * 
 * @param string $searchTerm Search term
 * @return array List of matching subjects
 */
function searchSubjects($searchTerm) {
    global $conn;
    
    $searchTerm = '%' . $searchTerm . '%';
    $stmt = executeQuery(
        $conn,
        "SELECT id, name, description, created_at FROM subjects WHERE name LIKE ? ORDER BY name ASC",
        [$searchTerm],
        's'
    );
    
    return fetchAll($stmt);
}
