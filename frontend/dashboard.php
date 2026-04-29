<?php
/**
 * Dashboard Page
 * Different views for admin and regular users
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';
require_once '../backend/courses.php';
require_once '../backend/subjects.php';
require_once '../backend/enrollments.php';

requireLogin();

// Get statistics for dashboard
$allCourses = getAllCourses();
$allSubjects = getAllSubjects();
$courseCount = count($allCourses);
$subjectCount = count($allSubjects);

if (isAdmin()) {
    $userCount = count(getAllUsers());
} else {
    $userEnrollmentCount = count(getUserEnrolledCourses($_SESSION['user_id']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Course Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-top: 4px solid #2563eb;
        }

        .stat-card.success {
            border-top-color: #10b981;
        }

        .stat-card.warning {
            border-top-color: #f59e0b;
        }

        .stat-card.danger {
            border-top-color: #ef4444;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2563eb;
            margin: 0.5rem 0;
        }

        .stat-card.success .stat-number {
            color: #10b981;
        }

        .stat-card.warning .stat-number {
            color: #f59e0b;
        }

        .stat-card.danger .stat-number {
            color: #ef4444;
        }

        .stat-label {
            color: #6b7280;
            font-weight: 500;
        }

        .quick-links {
            margin-top: 2rem;
        }

        .quick-links h2 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .link-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .link-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .link-card a {
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
        }

        .recent-section {
            margin-top: 2rem;
        }

        .recent-section h2 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: #1f2937;
        }
    </style>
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
        <h1>Welcome, <?php echo escapeOutput($_SESSION['user_name']); ?>!</h1>
        <p style="color: #6b7280; margin-bottom: 2rem;">
            <?php echo isAdmin() ? 'Administrator Dashboard' : 'Student Dashboard'; ?>
        </p>

        <!-- Statistics Dashboard -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-label">📚 Total Courses</div>
                <div class="stat-number"><?php echo $courseCount; ?></div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">🏷️ Total Subjects</div>
                <div class="stat-number"><?php echo $subjectCount; ?></div>
            </div>
            <?php if (isAdmin()): ?>
                <div class="stat-card warning">
                    <div class="stat-label">👥 Total Users</div>
                    <div class="stat-number"><?php echo $userCount; ?></div>
                </div>
            <?php else: ?>
                <div class="stat-card danger">
                    <div class="stat-label">✅ My Enrollments</div>
                    <div class="stat-number"><?php echo $userEnrollmentCount; ?></div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="quick-links">
            <h2>Quick Actions</h2>
            <div class="link-grid">
                <div class="link-card">
                    <a href="courses.php">View All Courses</a>
                </div>
                <div class="link-card">
                    <a href="subjects.php">Browse Subjects</a>
                </div>
                <?php if (isAdmin()): ?>
                    <div class="link-card">
                        <a href="courses.php?action=add">+ Add Course</a>
                    </div>
                    <div class="link-card">
                        <a href="subjects.php?action=add">+ Add Subject</a>
                    </div>
                    <div class="link-card">
                        <a href="classes.php">Manage Classes</a>
                    </div>
                    <div class="link-card">
                        <a href="users.php">Manage Users</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Courses -->
        <div class="recent-section">
            <h2>Recent Courses</h2>
            <?php if (count($allCourses) > 0): ?>
                <div class="card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course Title</th>
                                <th>Subject</th>
                                <th>Instructor</th>
                                <th>Start Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recentCourses = array_slice($allCourses, 0, 5);
                            foreach ($recentCourses as $course):
                            ?>
                                <tr>
                                    <td><?php echo escapeOutput($course['title']); ?></td>
                                    <td><?php echo escapeOutput($course['subject_name']); ?></td>
                                    <td><?php echo escapeOutput($course['instructor']); ?></td>
                                    <td><?php echo escapeOutput($course['start_date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No courses available yet.</div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/utils.js"></script>
</body>
</html>
