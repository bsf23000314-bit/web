<?php
/**
 * Subjects Management Page
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';
require_once '../backend/subjects.php';

requireLogin();

$error = '';
$success = '';
$action = $_GET['action'] ?? '';
$subjectId = $_GET['id'] ?? null;
$editSubject = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();
    
    $action = $_POST['action'] ?? '';
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if ($action === 'add') {
        $result = createSubject($name, $description);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: subjects.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? '';
        $result = updateSubject($id, $name, $description);
        if ($result['success']) {
            $success = $result['message'];
            header("Location: subjects.php");
            exit();
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'delete') {
        requireAdmin();
        $id = $_POST['id'] ?? '';
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            $result = deleteSubject($id);
            if ($result['success']) {
                $success = $result['message'];
                header("Location: subjects.php");
                exit();
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Load subject for editing
if ($action === 'edit' && $subjectId) {
    requireAdmin();
    $editSubject = getSubjectById($subjectId);
    if (!$editSubject) {
        $error = 'Subject not found.';
        $action = '';
    }
}

// Search
$searchTerm = $_GET['search'] ?? '';
$subjects = $searchTerm ? searchSubjects($searchTerm) : getAllSubjects();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects - Course Management System</title>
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
                    <?php echo $action === 'add' ? 'Add New Subject' : 'Edit Subject'; ?>
                </h2>
                <p class="card-subtitle">
                    <?php echo $action === 'add' ? 'Create a new course subject' : 'Update subject information'; ?>
                </p>
                
                <form method="POST" onsubmit="return validateForm('subjectForm');">
                    <input type="hidden" name="action" value="<?php echo escapeOutput($action); ?>">
                    <?php if ($editSubject): ?>
                        <input type="hidden" name="id" value="<?php echo escapeOutput($editSubject['id']); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Subject Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="name" name="name" 
                            value="<?php echo escapeOutput($editSubject['name'] ?? ''); ?>" 
                            placeholder="e.g., Mathematics, Science, Literature, History"
                            maxlength="100"
                            required>
                        <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Maximum 100 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" 
                            placeholder="Enter a brief description of this subject (optional)..."
                            maxlength="500"><?php echo escapeOutput($editSubject['description'] ?? ''); ?></textarea>
                        <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Maximum 500 characters</small>
                    </div>

                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">
                            <span style="display: inline-block; margin-right: 0.5rem;">✅</span>
                            <?php echo $action === 'add' ? 'Add Subject' : 'Update Subject'; ?>
                        </button>
                        <a href="subjects.php" class="btn btn-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
        <?php elseif ($action === 'delete' && isAdmin()): ?>
            <div class="card">
                <h2 class="card-title">Confirm Deletion</h2>
                <?php if ($editSubject): ?>
                    <p>Are you sure you want to delete this subject?</p>
                    <p><strong><?php echo escapeOutput($editSubject['name']); ?></strong></p>
                    <p style="color: #ef4444; font-weight: 500;">⚠️ This action cannot be undone.</p>
                    
                    <form method="POST" style="display: flex; gap: 1rem;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo escapeOutput($subjectId); ?>">
                        <input type="hidden" name="confirm" value="yes">
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        <a href="subjects.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Search -->
            <div class="card">
                <h2 class="card-title">Search Subjects</h2>
                <form method="GET" class="search-box">
                    <input type="text" name="search" placeholder="Search by subject name..." 
                        value="<?php echo escapeOutput($searchTerm); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="subjects.php" class="btn btn-secondary">Clear</a>
                </form>
            </div>

            <!-- Add Button (Admin) -->
            <?php if (isAdmin()): ?>
                <div style="margin-bottom: 1.5rem;">
                    <a href="subjects.php?action=add" class="btn btn-success">+ Add New Subject</a>
                </div>
            <?php endif; ?>

            <!-- Subjects List -->
            <div class="card">
                <h2 class="card-title">Subjects</h2>
                
                <?php if (count($subjects) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Subject Name</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <?php if (isAdmin()): ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject): ?>
                                <tr>
                                    <td><?php echo escapeOutput($subject['name']); ?></td>
                                    <td><?php echo escapeOutput(substr($subject['description'] ?? '', 0, 100)); ?></td>
                                    <td><?php echo escapeOutput($subject['created_at']); ?></td>
                                    <?php if (isAdmin()): ?>
                                        <td>
                                            <div class="table-actions">
                                                <a href="subjects.php?action=edit&id=<?php echo $subject['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="subjects.php?action=delete&id=<?php echo $subject['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No subjects found.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/utils.js"></script>
</body>
</html>
