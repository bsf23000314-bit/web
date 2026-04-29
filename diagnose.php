<?php
/**
 * Database Diagnostic & Admin Creation Script
 * Run this to verify database and create/fix admin user
 */

require_once 'config/db.php';

echo "<style>
body { font-family: Arial, sans-serif; background: #f9fafb; margin: 20px; }
.card { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.success { color: #065f46; background: #ecfdf5; border-left: 4px solid #10b981; }
.error { color: #7f1d1d; background: #fef2f2; border-left: 4px solid #ef4444; }
.info { color: #0c2340; background: #dbeafe; border-left: 4px solid #2563eb; }
h2 { margin: 0 0 10px 0; }
p { margin: 5px 0; }
</style>";

echo "<h1>🔍 Database Diagnostic Tool</h1>";

// Check if tables exist
echo "<div class='card'>";
echo "<h2>📊 Database Tables</h2>";

$tables = ['users', 'subjects', 'courses', 'classes', 'user_enrollments'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    $status = $result->num_rows > 0 ? '✅ EXISTS' : '❌ MISSING';
    echo "<p>$table: <strong>$status</strong></p>";
}
echo "</div>";

// Check users in database
echo "<div class='card'>";
echo "<h2>👥 Users in Database</h2>";

$result = $conn->query("SELECT id, name, email, role FROM users");
if ($result && $result->num_rows > 0) {
    echo "<p class='success'>Found " . $result->num_rows . " user(s):</p>";
    while ($row = $result->fetch_assoc()) {
        echo "<p>• <strong>" . htmlspecialchars($row['name']) . "</strong> (" . htmlspecialchars($row['email']) . ") - Role: " . $row['role'] . "</p>";
    }
} else {
    echo "<p class='error'>❌ No users found in database!</p>";
}
echo "</div>";

// Check admin user
echo "<div class='card'>";
echo "<h2>🔐 Admin User Check</h2>";

$result = $conn->query("SELECT id, name, email, role FROM users WHERE email = 'admin@example.com'");
if ($result && $result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p class='success'>✅ Admin user exists!</p>";
    echo "<p>Name: " . htmlspecialchars($admin['name']) . "</p>";
    echo "<p>Email: " . htmlspecialchars($admin['email']) . "</p>";
    echo "<p>Role: " . $admin['role'] . "</p>";
} else {
    echo "<p class='error'>❌ Admin user not found! Creating now...</p>";
    
    $admin_password = password_hash('Admin@123', PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $name, $email, $password);
    
    $name = 'Admin User';
    $email = 'admin@example.com';
    $password = $admin_password;
    
    if ($stmt->execute()) {
        echo "<p class='success'>✅ Admin user created successfully!</p>";
        echo "<p><strong>Email:</strong> admin@example.com</p>";
        echo "<p><strong>Password:</strong> Admin@123</p>";
    } else {
        echo "<p class='error'>❌ Failed to create admin user: " . $conn->error . "</p>";
    }
    $stmt->close();
}
echo "</div>";

// Test database connection
echo "<div class='card'>";
echo "<h2>🔗 Database Connection</h2>";
if ($conn->connect_error) {
    echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p class='success'>✅ Connected to: " . DB_HOST . "</p>";
    echo "<p class='success'>✅ Database: " . DB_NAME . "</p>";
}
echo "</div>";

// Next steps
echo "<div class='card info'>";
echo "<h2>📋 Next Steps</h2>";
echo "<p>1. Try logging in with: <strong>admin@example.com</strong> / <strong>Admin@123</strong></p>";
echo "<p>2. If still having issues, check the error message carefully</p>";
echo "<p>3. Make sure the user_enrollments table was created (see above)</p>";
echo "<p><a href='frontend/login.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px;'>← Back to Login</a></p>";
echo "</div>";

$conn->close();
?>
