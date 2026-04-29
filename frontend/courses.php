<?php
/**
 * Courses Management Page
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';
require_once '../backend/courses.php';
require_once '../backend/subjects.php';
require_once '../backend/enrollments.php';

requireLogin();

$error = '';
$success = '';
$action = $_GET['action'] ?? '';
$courseId = $_GET['id'] ?? null;
$editCourse = null;
$allSubjects = getAllSubjects();

// Handle user enrollment/unenrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    
    if ($postAction === 'enroll' && !isAdmin()) {
        $courseId = $_POST['course_id'] ?? '';
        $result = enrollCourse($_SESSION['user_id'], $courseId);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($postAction === 'unenroll' && !isAdmin()) {
        $courseId = $_POST['course_id'] ?? '';
        $result = unenrollCourse($_SESSION['user_id'], $courseId);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Handle admin CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $action = $_POST['action'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $instructor = $_POST['instructor'] ?? '';
    $subjectId = $_POST['subject_id'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    
    if ($action === 'add') {
        $result = createCourse($subjectId, $title, $description, $instructor, $startDate, $endDate);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: courses.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? '';
        $result = updateCourse($id, $subjectId, $title, $description, $instructor, $startDate, $endDate);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: courses.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            $result = deleteCourse($id);
            if ($result['success']) {
                $success = $result['message'];
                header("Location: courses.php");
                exit();
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Load course for editing
if ($action === 'edit' && $courseId && isAdmin()) {
    $editCourse = getCourseById($courseId);
    if (!$editCourse) {
        $error = 'Course not found.';
        $action = '';
    }
}

// Search and filter
$searchTerm = $_GET['search'] ?? '';
$filterSubject = $_GET['subject'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

if (!isAdmin()) {
    // For regular users, show available courses and their enrollments
    $userEnrolled = getUserEnrolledCourses($_SESSION['user_id']);
} else {
    // For admins, show all courses
    $courses = getAllCourses();
    
    if ($searchTerm) {
        $courses = searchCourses($searchTerm);
    } elseif ($filterSubject) {
        $courses = filterCoursesBySubject($filterSubject);
    } elseif ($dateFrom && $dateTo) {
        $courses = searchCoursesByDateRange($dateFrom, $dateTo);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Course Management System</title>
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

        <!-- Add/Edit Form (Admin only) -->
        <?php if (isAdmin() && ($action === 'add' || $action === 'edit')): ?>
            <div class="card">
                <h2 class="card-title">
                    <span style="display: inline-block; margin-right: 0.5rem;">📚</span>
                    <?php echo $action === 'add' ? 'Create New Course' : 'Edit Course'; ?>
                </h2>
                <p class="card-subtitle">
                    <?php echo $action === 'add' ? 'Add a new course to the system' : 'Update course information'; ?>
                </p>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo escapeOutput($action); ?>">
                    <?php if ($editCourse): ?>
                        <input type="hidden" name="id" value="<?php echo escapeOutput($editCourse['id']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="subject_id">Subject <span style="color: #ef4444;">*</span></label>
                        <select id="subject_id" name="subject_id" required>
                            <option value="">-- Select Subject --</option>
                            <?php foreach ($allSubjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                    <?php echo ($editCourse && $editCourse['subject_id'] == $subject['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($subject['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="title">Course Title <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="title" name="title" 
                            value="<?php echo escapeOutput($editCourse['title'] ?? ''); ?>"
                            placeholder="e.g., Introduction to Mathematics"
                            maxlength="150"
                            required>
                        <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Maximum 150 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" 
                            placeholder="Describe the course content and objectives..."
                            maxlength="1000"><?php echo escapeOutput($editCourse['description'] ?? ''); ?></textarea>
                        <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Optional - Maximum 1000 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="instructor">Instructor Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="instructor" name="instructor" 
                            value="<?php echo escapeOutput($editCourse['instructor'] ?? ''); ?>"
                            placeholder="e.g., Dr. John Smith"
                            maxlength="100"
                            required>
                        <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Maximum 100 characters</small>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="start_date">Start Date <span style="color: #ef4444;">*</span></label>
                            <input type="date" id="start_date" name="start_date" 
                                value="<?php echo escapeOutput($editCourse['start_date'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="end_date">End Date <span style="color: #ef4444;">*</span></label>
                            <input type="date" id="end_date" name="end_date" 
                                value="<?php echo escapeOutput($editCourse['end_date'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">
                            <span style="display: inline-block; margin-right: 0.5rem;">✅</span>
                            <?php echo $action === 'add' ? 'Create Course' : 'Update Course'; ?>
                        </button>
                        <a href="courses.php" class="btn btn-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
        <?php elseif ($action === 'delete' && isAdmin()): ?>
            <div class="card">
                <h2 class="card-title">Confirm Deletion</h2>
                <?php if ($editCourse): ?>
                    <p>Are you sure you want to delete this course?</p>
                    <p><strong><?php echo escapeOutput($editCourse['title']); ?></strong></p>
                    
                    <form method="POST" style="display: flex; gap: 1rem;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo escapeOutput($courseId); ?>">
                        <input type="hidden" name="confirm" value="yes">
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        <a href="courses.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- ADMIN VIEW -->
            <?php if (isAdmin()): ?>
                <!-- Search and Filter -->
                <div class="card">
                    <h2 class="card-title">🔍 Search & Filter Courses</h2>
                    <form method="GET" class="search-box">
                        <input type="text" name="search" placeholder="Search by title or description..." 
                            value="<?php echo escapeOutput($searchTerm); ?>">
                        <select name="subject">
                            <option value="">-- All Subjects --</option>
                            <?php foreach ($allSubjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                    <?php echo ($filterSubject == $subject['id']) ? 'selected' : ''; ?>>
                                    <?php echo escapeOutput($subject['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="date" name="date_from" placeholder="From Date" 
                            value="<?php echo escapeOutput($dateFrom); ?>">
                        <input type="date" name="date_to" placeholder="To Date" 
                            value="<?php echo escapeOutput($dateTo); ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="courses.php" class="btn btn-secondary">Clear</a>
                    </form>
                </div>

                <!-- Add Button (Admin) -->
                <div style="margin-bottom: 1.5rem;">
                    <a href="courses.php?action=add" class="btn btn-success">➕ Add New Course</a>
                </div>

                <!-- Courses List -->
                <div class="card">
                    <h2 class="card-title">📚 All Courses (Admin View)</h2>
                    
                    <?php if (count($courses) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Subject</th>
                                    <th>Instructor</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td><?php echo escapeOutput($course['title']); ?></td>
                                        <td><?php echo escapeOutput($course['subject_name']); ?></td>
                                        <td><?php echo escapeOutput($course['instructor']); ?></td>
                                        <td><?php echo escapeOutput($course['start_date']); ?></td>
                                        <td><?php echo escapeOutput($course['end_date']); ?></td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="courses.php?action=edit&id=<?php echo $course['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                                <a href="courses.php?action=delete&id=<?php echo $course['id']; ?>" class="btn btn-danger btn-sm">🗑️ Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">No courses found.</div>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <!-- USER VIEW - Enrolled Courses -->
                <div class="card">
                    <h2 class="card-title">📖 My Enrolled Courses</h2>
                    
                    <?php if (count($userEnrolled) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Course Title</th>
                                    <th>Subject</th>
                                    <th>Instructor</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($userEnrolled as $course): ?>
                                    <tr>
                                        <td><?php echo escapeOutput($course['title']); ?></td>
                                        <td><?php echo escapeOutput($course['subject_name']); ?></td>
                                        <td><?php echo escapeOutput($course['instructor']); ?></td>
                                        <td><?php echo escapeOutput($course['start_date']); ?></td>
                                        <td><?php echo escapeOutput($course['end_date']); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="unenroll">
                                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Drop this course?');">❌ Drop</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">You are not enrolled in any courses yet.</div>
                    <?php endif; ?>
                </div>

                <!-- USER VIEW - Available Courses to Enroll -->
                <div class="card" style="margin-top: 2rem;">
                    <h2 class="card-title">🆕 Available Courses to Enroll</h2>
                    
                    <?php 
                    $availableCourses = getAvailableCoursesForUser($_SESSION['user_id']);
                    ?>
                    
                    <?php if (count($availableCourses) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Course Title</th>
                                    <th>Subject</th>
                                    <th>Instructor</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($availableCourses as $course): ?>
                                    <tr>
                                        <td><?php echo escapeOutput($course['title']); ?></td>
                                        <td><?php echo escapeOutput($course['subject_name']); ?></td>
                                        <td><?php echo escapeOutput($course['instructor']); ?></td>
                                        <td><?php echo escapeOutput($course['start_date']); ?></td>
                                        <td><?php echo escapeOutput($course['end_date']); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="enroll">
                                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-sm">➕ Enroll</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">All courses are already enrolled or none available.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="../assets/js/utils.js"></script>
</body>
</html>
