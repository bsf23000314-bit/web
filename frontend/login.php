<?php
/**
 * Login Page
 */

require_once '../backend/session.php';
require_once '../backend/auth.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($email, $password);
    
    if ($result['success']) {
        // Set session
        setSession(
            $result['user']['id'],
            $result['user']['email'],
            $result['user']['name'],
            $result['user']['role']
        );
        header('Location: dashboard.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Course Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 5rem auto;
            padding: 2rem;
        }

        .login-form {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .login-form h1 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #2563eb;
        }

        .login-form p {
            text-align: center;
            margin-top: 1.5rem;
            color: #6b7280;
        }

        .login-form a {
            color: #2563eb;
            text-decoration: none;
        }

        .login-form a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <form method="POST" class="login-form">
            <h1>Course Management System</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>

            <p>Don't have an account? <a href="register.php">Register here</a></p>
            
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e5e7eb; font-size: 0.85rem; color: #6b7280;">
                <p><strong>Demo Credentials:</strong></p>
                <p>Email: admin@example.com<br>Password: Admin@123</p>
            </div>

            
        </form>
    </div>
</body>
</html>
