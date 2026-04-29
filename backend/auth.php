<?php
/**
 * Authentication Handler
 * 
 * Handles user registration, login, and password management with secure hashing.
 */

require_once '../config/db.php';

/**
 * Register a new user
 * 
 * @param string $name User's full name
 * @param string $email User's email address
 * @param string $password Plain text password
 * @return array ['success' => bool, 'message' => string]
 */
function registerUser($name, $email, $password) {
    global $conn;
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required.'];
    }
    
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Invalid email format.'];
    }
    
    if (strlen($password) < 8) {
        return ['success' => false, 'message' => 'Password must be at least 8 characters.'];
    }
    
    // Check if email already exists
    $stmt = executeQuery($conn, "SELECT id FROM users WHERE email = ?", [$email], 's');
    if ($stmt && $stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert user
    $stmt = executeQuery(
        $conn,
        "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')",
        [$name, $email, $hashedPassword],
        'sss'
    );
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Registration successful. Please login.'];
    } else {
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Login user and return user data if credentials are valid
 * 
 * @param string $email User's email
 * @param string $password Plain text password
 * @return array ['success' => bool, 'user' => array|null, 'message' => string]
 */
function loginUser($email, $password) {
    global $conn;
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        return ['success' => false, 'user' => null, 'message' => 'Email and password are required.'];
    }
    
    // Query user by email
    $stmt = executeQuery($conn, "SELECT id, name, email, password, role FROM users WHERE email = ?", [$email], 's');
    
    if (!$stmt) {
        return ['success' => false, 'user' => null, 'message' => 'Login failed. Please try again.'];
    }
    
    $user = fetchOne($stmt);
    
    if (!$user) {
        return ['success' => false, 'user' => null, 'message' => 'Invalid email or password.'];
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'user' => null, 'message' => 'Invalid email or password.'];
    }
    
    // Return user without password hash
    unset($user['password']);
    
    return ['success' => true, 'user' => $user, 'message' => 'Login successful.'];
}

/**
 * Update user password
 * 
 * @param int $userId User ID
 * @param string $oldPassword Current password
 * @param string $newPassword New password
 * @return array ['success' => bool, 'message' => string]
 */
function updatePassword($userId, $oldPassword, $newPassword) {
    global $conn;
    
    // Validate inputs
    if (empty($oldPassword) || empty($newPassword)) {
        return ['success' => false, 'message' => 'Both password fields are required.'];
    }
    
    if (strlen($newPassword) < 8) {
        return ['success' => false, 'message' => 'New password must be at least 8 characters.'];
    }
    
    // Get current password hash
    $stmt = executeQuery($conn, "SELECT password FROM users WHERE id = ?", [$userId], 'i');
    $user = fetchOne($stmt);
    
    if (!$user) {
        return ['success' => false, 'message' => 'User not found.'];
    }
    
    // Verify old password
    if (!password_verify($oldPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect.'];
    }
    
    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    
    // Update password
    $stmt = executeQuery($conn, "UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $userId], 'si');
    
    if ($stmt) {
        return ['success' => true, 'message' => 'Password updated successfully.'];
    } else {
        return ['success' => false, 'message' => 'Failed to update password.'];
    }
}

/**
 * Get user by ID
 * 
 * @param int $userId User ID
 * @return array|null User data or null if not found
 */
function getUserById($userId) {
    global $conn;
    
    $stmt = executeQuery($conn, "SELECT id, name, email, role, created_at FROM users WHERE id = ?", [$userId], 'i');
    return fetchOne($stmt);
}

/**
 * Get all users (admin only)
 * 
 * @return array List of users
 */
function getAllUsers() {
    global $conn;
    
    $stmt = executeQuery($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
    return fetchAll($stmt);
}

/**
 * Delete user (admin only)
 * 
 * @param int $userId User ID to delete
 * @return bool Success status
 */
function deleteUser($userId) {
    global $conn;
    
    $stmt = executeQuery($conn, "DELETE FROM users WHERE id = ?", [$userId], 'i');
    return $stmt !== false;
}
