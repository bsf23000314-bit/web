<?php
/**
 * Logout Page
 */

require_once '../backend/session.php';

// Logout user
logout();

// Redirect to login
header('Location: login.php');
exit();
?>
