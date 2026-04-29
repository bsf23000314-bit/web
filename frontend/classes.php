<?php
/**
 * Classes Management Page (Admin Only)
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';
require_once '../backend/classes.php';
require_once '../backend/courses.php';

requireAdmin();

$error = '';
$success = '';
$action = $_GET['action'] ?? '';
$classId = $_GET['id'] ?? null;
$editClass = null;
$allCourses = getAllCourses();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $courseId = $_POST['course_id'] ?? '';
    $classDate = $_POST['class_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $location = $_POST['location'] ?? '';
    
    if ($action === 'add') {
        $result = createClass($courseId, $classDate, $startTime, $endTime, $location);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: classes.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? '';
        $result = updateClass($id, $courseId, $classDate, $startTime, $endTime, $location);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: classes.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            $result = deleteClass($id);
            if ($result['success']) {
                $success = $result['message'];
                header("Location: classes.php");
                exit();
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Load class for editing
if ($action === 'edit' && $classId) {
    $editClass = getClassById($classId);
    if (!$editClass) {
        $error = 'Class not found.';
        $action = '';
    }
}

// Search and filter
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';
$courseFilter = $_GET['course'] ?? '';

$classes = getAllClasses();

if ($dateFrom && $dateTo) {
    $classes = getClassesByDateRange($dateFrom, $dateTo);
} elseif ($courseFilter) {
    $classes = getClassesByCourse($courseFilter);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes - Course Management System</title>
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
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo escapeOutput($success); ?></div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card">
                <h2 class="card-title">
                    <span style="display: inline-block; margin-right: 0.5rem;">📅</span>
                    <?php echo $action === 'add' ? 'Schedule New Class' : 'Edit Class Schedule'; ?>
                </h2>
                <p class="card-subtitle">
                    <?php echo $action === 'add' ? 'Create a new class session' : 'Update class information'; ?>
                </p>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo escapeOutput($action); ?>">
                    <?php if ($editClass): ?>
                        <input type="hidden" name="id" value="<?php echo escapeOutput($editClass['id']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="course_id">Course <span style="color: #ef4444;">*</span></label>
                        <select id="course_id" name="course_id" required>
                            <option value="">-- Select Course --</option>
                            <?php foreach ($allCourses as $course): ?>
                                <option value="<?php echo $course['id']; ?>" 
                                    <?php echo ($editClass && $editClass['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($course['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="class_date">Class Date <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="class_date" name="class_date" 
                            value="<?php echo escapeOutput($editClass['class_date'] ?? ''); ?>" required>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="start_time">Start Time <span style="color: #ef4444;">*</span></label>
                            <input type="time" id="start_time" name="start_time" 
                                value="<?php echo escapeOutput($editClass['start_time'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="end_time">End Time <span style="color: #ef4444;">*</span></label>
                            <input type="time" id="end_time" name="end_time" 
                                value="<?php echo escapeOutput($editClass['end_time'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" 
                            value="<?php echo escapeOutput($editClass['location'] ?? ''); ?>" 
                            placeholder="e.g., Room 101, Lab A, Building B - 3rd Floor"
                            maxlength="150">
                    </div>

                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">
                            <span style="display: inline-block; margin-right: 0.5rem;">✅</span>
                            <?php echo $action === 'add' ? 'Schedule Class' : 'Update Class'; ?>
                        </button>
                        <a href="classes.php" class="btn btn-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
        <?php elseif ($action === 'delete'): ?>
            <div class="card">
                <h2 class="card-title">Confirm Deletion</h2>
                <?php if ($editClass): ?>
                    <p>Are you sure you want to delete this class?</p>
                    <p><strong><?php echo escapeOutput($editClass['course_title']); ?></strong><br>
                    <?php echo escapeOutput($editClass['class_date']); ?> 
                    <?php echo escapeOutput($editClass['start_time']); ?> - 
                    <?php echo escapeOutput($editClass['end_time']); ?></p>
                    
                    <form method="POST" style="display: flex; gap: 1rem;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo escapeOutput($classId); ?>">
                        <input type="hidden" name="confirm" value="yes">
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        <a href="classes.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Filter -->
            <div class="card">
                <h2 class="card-title">Filter Classes</h2>
                <form method="GET" class="search-box">
                    <select name="course">
                        <option value="">-- All Courses --</option>
                        <?php foreach ($allCourses as $course): ?>
                            <option value="<?php echo $course['id']; ?>" 
                                <?php echo ($courseFilter == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo escapeOutput($course['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="date" name="date_from" placeholder="From Date" 
                        value="<?php echo escapeOutput($dateFrom); ?>">
                    <input type="date" name="date_to" placeholder="To Date" 
                        value="<?php echo escapeOutput($dateTo); ?>">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="classes.php" class="btn btn-secondary">Clear</a>
                </form>
            </div>

            <!-- Add Button -->
            <div style="margin-bottom: 1.5rem;">
                <a href="classes.php?action=add" class="btn btn-success">+ Add New Class</a>
            </div>

            <!-- Classes List -->
            <div class="card">
                <h2 class="card-title">Classes</h2>
                
                <?php if (count($classes) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $cls): ?>
                                <tr>
                                    <td><?php echo escapeOutput($cls['course_title']); ?></td>
                                    <td><?php echo escapeOutput($cls['class_date']); ?></td>
                                    <td><?php echo escapeOutput($cls['start_time']); ?> - <?php echo escapeOutput($cls['end_time']); ?></td>
                                    <td><?php echo escapeOutput($cls['location'] ?? '-'); ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="classes.php?action=edit&id=<?php echo $cls['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="classes.php?action=delete&id=<?php echo $cls['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No classes found.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/utils.js"></script>
</body>
</html>
