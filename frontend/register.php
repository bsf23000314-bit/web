<?php
/**
 * Register Page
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

// Handle registration submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate passwords match
    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $result = registerUser($name, $email, $password);
        
        if ($result['success']) {
            $success = $result['message'];
            // Clear form
            $name = '';
            $email = '';
            $password = '';
            $confirmPassword = '';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Course Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .register-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem 1rem;
        }

        .register-form {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .register-form h1 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #2563eb;
        }

        .register-form p {
            text-align: center;
            margin-top: 1.5rem;
            color: #6b7280;
        }

        .register-form a {
            color: #2563eb;
            text-decoration: none;
        }

        .register-form a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            background-color: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            color: #0c2340;
        }

        .password-requirements ul {
            margin: 0.5rem 0 0 1.5rem;
            padding-left: 0;
        }

        .password-requirements li {
            margin: 0.25rem 0;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <form method="POST" class="register-form">
            <h1>Create Account</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo escapeOutput($success); ?>
                    <br><a href="login.php">Click here to login</a>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo escapeOutput($name); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo escapeOutput($email); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-requirements">
                    <strong>Password must contain:</strong>
                    <ul>
                        <li>At least 8 characters</li>
                        <li>Mix of uppercase and lowercase letters</li>
                        <li>At least one number</li>
                    </ul>
                </div>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>

            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</body>
</html>
