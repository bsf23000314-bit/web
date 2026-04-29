<?php
/**
 * Database Configuration File
 * 
 * This file handles MySQLi connection and provides reusable database functions
 * for prepared statements, escaping, and secure queries.
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'course_management');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

/**
 * Execute a prepared statement query
 * 
 * @param object $conn MySQLi connection object
 * @param string $query SQL query with placeholders (?, ?, ?)
 * @param array $params Array of values to bind to the query
 * @param string $types Type string for parameters (s=string, i=integer, d=double, b=blob)
 * @return mixed Result object or false on failure
 */
function executeQuery($conn, $query, $params = [], $types = '') {
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        // Determine types if not provided
        if (empty($types)) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
        }
        
        // Bind parameters
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        return false;
    }
    
    return $stmt;
}

/**
 * Fetch all results as associative array
 * 
 * @param object $stmt Prepared statement object
 * @return array Array of rows or empty array
 */
function fetchAll($stmt) {
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Fetch a single row
 * 
 * @param object $stmt Prepared statement object
 * @return array Single row as associative array or null
 */
function fetchOne($stmt) {
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Escape output to prevent XSS attacks
 * 
 * @param string $text Text to escape
 * @return string Escaped text
 */
function escapeOutput($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 * 
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get the last inserted ID
 * 
 * @param object $conn MySQLi connection object
 * @return int Last insert ID
 */
function getLastInsertId($conn) {
    return $conn->insert_id;
}
