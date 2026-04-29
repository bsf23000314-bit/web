# Installation & Deployment Guide

## Prerequisites

- XAMPP installed with Apache and MySQL running
- PHP 7.2 or higher
- MySQL 5.7 or higher

## Step-by-Step Installation

### 1. Copy Project Files

Copy all files from this project to:
```
C:\xampp\htdocs\web
```

Verify the folder structure:
```
web/
├── frontend/          (UI pages)
├── backend/           (PHP logic)
├── config/            (Database configuration)
├── assets/
│   ├── css/
│   └── js/
├── sql/               (Database schema)
└── README.md
```

### 2. Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database: `course_management`
3. Select the database and click "Import"
4. Choose the file: `sql/schema.sql`
5. Click "Go" to import

Alternatively, use MySQL command line:
```bash
mysql -u root -p < C:\xampp\htdocs\web\sql\schema.sql
```

### 3. Verify Database Configuration

The default database configuration in `/config/db.php` is:
- **Host**: localhost
- **User**: root
- **Password**: (empty)
- **Database**: course_management

If your MySQL uses a different password, update `/config/db.php`:

```php
define('DB_PASS', 'your_password');
```

### 4. Access the Application

Open your browser and navigate to:
```
http://localhost/web/frontend/login.php
```

### 5. Default Admin Credentials

- **Email**: admin@example.com
- **Password**: Admin@123

⚠️ **Important**: Change the admin password after first login!

## Features Overview

### User Management
- User registration with email validation
- Secure login with password hashing (bcrypt)
- Session-based authentication
- Role-based access control (admin/user)
- Password change functionality

### Course Management (Admin)
- Create, read, update, delete courses
- Assign courses to subjects
- Set course dates and instructors
- Search courses by name or description
- Filter courses by subject and date range

### Subject Management (Admin)
- Create, read, update, delete subjects
- Search subjects by name
- Prevent deletion of subjects with courses

### Class Management (Admin)
- Schedule classes for courses
- Define class date, time, and location
- Validate class dates within course date range
- Filter classes by course and date range

### Dashboard
- Statistics overview (courses, subjects, users)
- Quick access links to main features
- Recent courses display
- Different views for admin and regular users

## Security Features

✅ **SQL Injection Prevention**: All queries use prepared statements with parameterized binding
✅ **XSS Protection**: All outputs are escaped using `htmlspecialchars()`
✅ **Password Security**: Passwords hashed with bcrypt (PASSWORD_BCRYPT)
✅ **Input Validation**: All user inputs validated before database operations
✅ **CSRF Protection**: Session-based authentication
✅ **Role-Based Access Control**: Separate permissions for admin and users
✅ **Error Handling**: Safe error messages without revealing system details

## API Reference

### Authentication (backend/auth.php)
- `registerUser($name, $email, $password)` - Register new user
- `loginUser($email, $password)` - Authenticate user
- `updatePassword($userId, $oldPassword, $newPassword)` - Change password
- `getUserById($userId)` - Get user data
- `getAllUsers()` - Get all users (admin)
- `deleteUser($userId)` - Delete user (admin)

### Courses (backend/courses.php)
- `createCourse($subjectId, $title, $description, $instructor, $startDate, $endDate)`
- `getAllCourses()`
- `getCourseById($courseId)`
- `updateCourse($courseId, $subjectId, $title, ...)`
- `deleteCourse($courseId)`
- `searchCourses($searchTerm)`
- `filterCoursesBySubject($subjectId)`
- `searchCoursesByDateRange($startDate, $endDate)`

### Subjects (backend/subjects.php)
- `createSubject($name, $description)`
- `getAllSubjects()`
- `getSubjectById($subjectId)`
- `updateSubject($subjectId, $name, $description)`
- `deleteSubject($subjectId)`
- `searchSubjects($searchTerm)`

### Classes (backend/classes.php)
- `createClass($courseId, $classDate, $startTime, $endTime, $location)`
- `getAllClasses()`
- `getClassesByCourse($courseId)`
- `getClassById($classId)`
- `updateClass($classId, $courseId, $classDate, ...)`
- `deleteClass($classId)`
- `getClassesByDateRange($startDate, $endDate)`

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

### Subjects Table
```sql
CREATE TABLE subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

### Courses Table
```sql
CREATE TABLE courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    instructor VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);
```

### Classes Table
```sql
CREATE TABLE classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    class_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(150) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
```

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `/config/db.php`
- Ensure database `course_management` exists

### Login Issues
- Clear browser cookies and cache
- Verify database schema imported correctly
- Check user exists in database via phpMyAdmin

### File Upload Issues
- Ensure `/assets` directory is writable
- Check file permissions on XAMPP folder

### Session Issues
- Verify PHP session.save_path is writable
- Check session timeout settings in php.ini

## Production Deployment Tips

1. **Change Database Credentials**: Update `/config/db.php` with production credentials
2. **Update Admin Password**: Change default admin password immediately
3. **Enable SSL/HTTPS**: Use SSL certificate for production
4. **Set Secure Session Cookies**: Add to `/config/db.php`:
   ```php
   ini_set('session.cookie_secure', true);
   ini_set('session.cookie_httponly', true);
   ```
5. **Error Logging**: Configure error logs in php.ini
6. **Backup Database**: Regular database backups recommended
7. **Rate Limiting**: Implement rate limiting for login attempts

## File Structure

```
web/
├── frontend/
│   ├── login.php          (Login page)
│   ├── register.php       (Registration page)
│   ├── dashboard.php      (Main dashboard)
│   ├── courses.php        (Courses CRUD)
│   ├── subjects.php       (Subjects CRUD)
│   ├── classes.php        (Classes CRUD - Admin)
│   ├── users.php          (Users management - Admin)
│   └── logout.php         (Logout handler)
│
├── backend/
│   ├── session.php        (Session management)
│   ├── auth.php           (Authentication logic)
│   ├── courses.php        (Courses CRUD functions)
│   ├── subjects.php       (Subjects CRUD functions)
│   └── classes.php        (Classes CRUD functions)
│
├── config/
│   └── db.php             (Database connection)
│
├── assets/
│   ├── css/
│   │   └── style.css      (Main stylesheet)
│   └── js/
│       └── utils.js       (JavaScript utilities)
│
├── sql/
│   └── schema.sql         (Database schema)
│
└── README.md              (Project documentation)
```

## Contact & Support

For issues or questions, ensure:
1. XAMPP is running (Apache + MySQL)
2. Files are in correct location: `C:\xampp\htdocs\web`
3. Database schema is imported
4. PHP version is 7.2 or higher

## License

This project is provided as-is for educational purposes.
