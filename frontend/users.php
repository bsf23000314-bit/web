<?php
/**
 * Users Management Page (Admin Only)
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';
require_once '../backend/enrollments.php';

requireAdmin();

$error = '';
$success = '';

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete') {
        $userId = $_POST['user_id'] ?? '';
        
        // Prevent deleting self
        if ($userId == $_SESSION['user_id']) {
            $error = 'You cannot delete your own account.';
        } else {
            // First, unenroll user from all courses
            $enrolledCourses = getUserEnrolledCourses($userId);
            foreach ($enrolledCourses as $course) {
                unenrollCourse($userId, $course['id']);
            }
            
            $result = deleteUser($userId);
            if ($result) {
                $success = 'User deleted successfully.';
            } else {
                $error = 'Failed to delete user.';
            }
        }
    }
}

$users = getAllUsers();
$adminCount = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
$userRegularCount = count(array_filter($users, fn($u) => $u['role'] === 'user'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Course Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="dashboard.php" class="navbar-brand">📚 Course Management</a>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="subjects.php">Subjects</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="classes.php">Classes</a></li>
                    <li><a href="users.php">Users</a></li>
                <?php endif; ?>
                <li class="user-info">👤 <?php echo escapeOutput($_SESSION['user_name']); ?></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1>👥 User Management</h1>
        <p style="color: #6b7280; margin-bottom: 2rem;">View and manage all registered users in the system</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo escapeOutput($success); ?></div>
        <?php endif; ?>

        <!-- Users List -->
        <div class="card">
            <h2 class="card-title">📋 All Users (Total: <?php echo count($users); ?>)</h2>
            
            <?php if (count($users) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo escapeOutput($user['name']); ?></strong>
                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                            <span style="background: #dbeafe; color: #0c2340; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; margin-left: 0.5rem;">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo escapeOutput($user['email']); ?></td>
                                    <td>
                                        <span class="badge" style="
                                            padding: 0.35rem 0.75rem; 
                                            border-radius: 0.375rem; 
                                            font-size: 0.875rem; 
                                            font-weight: 600;
                                            background-color: <?php echo $user['role'] === 'admin' ? '#fecaca' : '#a7f3d0'; ?>;
                                            color: <?php echo $user['role'] === 'admin' ? '#7f1d1d' : '#065f46'; ?>;
                                        ">
                                            <?php echo strtoupper($user['role']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span style="
                                            display: inline-block;
                                            width: 10px;
                                            height: 10px;
                                            border-radius: 50%;
                                            background-color: #10b981;
                                        "></span>
                                        <span style="color: #10b981; font-size: 0.875rem;">Active</span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Are you sure? This will delete the user and unenroll them from all courses.');">
                                                        🗑️ Delete
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #6b7280; font-size: 0.875rem; padding: 0.5rem 1rem;">Current Admin</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No users found.</div>
            <?php endif; ?>
        </div>

        <!-- User Statistics -->
        <div class="card" style="margin-top: 2rem;">
            <h2 class="card-title">📊 User Statistics</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div style="text-align: center; padding: 1.5rem; background: #f0f9ff; border-radius: 0.5rem; border-left: 4px solid #2563eb;">
                    <div style="font-size: 2.5rem; font-weight: bold; color: #2563eb;">
                        <?php echo count($users); ?>
                    </div>
                    <div style="color: #0c2340; margin-top: 0.5rem; font-weight: 500;">Total Users</div>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #fef2f2; border-radius: 0.5rem; border-left: 4px solid #ef4444;">
                    <div style="font-size: 2.5rem; font-weight: bold; color: #ef4444;">
                        <?php echo $adminCount; ?>
                    </div>
                    <div style="color: #7f1d1d; margin-top: 0.5rem; font-weight: 500;">Administrators</div>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #ecfdf5; border-radius: 0.5rem; border-left: 4px solid #10b981;">
                    <div style="font-size: 2.5rem; font-weight: bold; color: #10b981;">
                        <?php echo $userRegularCount; ?>
                    </div>
                    <div style="color: #065f46; margin-top: 0.5rem; font-weight: 500;">Regular Users</div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/utils.js"></script>
</body>
</html>
