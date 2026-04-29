<?php
/**
 * Session Handler
 * 
 * Manages session initialization and user authentication state.
 */

session_start();

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Check if user is admin
 * 
 * @return bool True if logged-in user is admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /web/frontend/login.php');
        exit();
    }
}

/**
 * Redirect to login if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /web/frontend/dashboard.php');
        exit();
    }
}

/**
 * Get current logged-in user ID
 * 
 * @return int|null User ID or null if not logged in
 */
function getCurrentUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Set session for logged-in user
 * 
 * @param int $userId User ID
 * @param string $email User email
 * @param string $name User name
 * @param string $role User role (admin/user)
 */
function setSession($userId, $email, $name, $role) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = $role;
}

/**
 * Destroy session and logout user
 */
function logout() {
    session_unset();
    session_destroy();
}
