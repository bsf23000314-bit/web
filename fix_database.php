<?php
/**
 * Database Fix Script
 * Run this once to create missing tables
 */

require_once 'config/db.php';

$tables_created = 0;
$errors = [];

// Check if user_enrollments table exists
$result = $conn->query("SHOW TABLES LIKE 'user_enrollments'");

if ($result->num_rows === 0) {
    // Create the table
    $sql = "
    CREATE TABLE IF NOT EXISTS user_enrollments (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        course_id INT UNSIGNED NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_enrollment (user_id, course_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";
    
    if ($conn->query($sql)) {
        $tables_created++;
        echo "<div style='padding: 20px; background: #ecfdf5; border: 1px solid #10b981; border-radius: 5px; margin: 20px;'>";
        echo "<h2 style='color: #065f46; margin: 0 0 10px 0;'>✅ Database Fixed!</h2>";
        echo "<p style='color: #065f46; margin: 5px 0;'>Created 'user_enrollments' table successfully.</p>";
        echo "</div>";
    } else {
        $errors[] = "Failed to create user_enrollments table: " . $conn->error;
    }
} else {
    echo "<div style='padding: 20px; background: #dbeafe; border: 1px solid #2563eb; border-radius: 5px; margin: 20px;'>";
    echo "<h2 style='color: #0c2340; margin: 0 0 10px 0;'>✓ All tables exist!</h2>";
    echo "<p style='color: #0c2340; margin: 5px 0;'>The 'user_enrollments' table is already created.</p>";
    echo "</div>";
}

// Display errors if any
if (!empty($errors)) {
    echo "<div style='padding: 20px; background: #fef2f2; border: 1px solid #ef4444; border-radius: 5px; margin: 20px;'>";
    echo "<h2 style='color: #7f1d1d; margin: 0 0 10px 0;'>❌ Errors:</h2>";
    foreach ($errors as $error) {
        echo "<p style='color: #7f1d1d; margin: 5px 0;'>" . htmlspecialchars($error) . "</p>";
    }
    echo "</div>";
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Fix</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Maintenance</h1>
        <p>If you saw the above message, the database has been fixed and you can now use the application.</p>
        <a href="frontend/login.php">← Back to Login</a>
    </div>
</body>
</html>
