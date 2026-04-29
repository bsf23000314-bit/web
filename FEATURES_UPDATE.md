# Enhanced CRUD Features - Update Guide

## New Features Implemented

### 1. User Enrollment System
- Users can now **enroll/drop courses**
- New `user_enrollments` table created to track enrollments
- Users see only available courses they haven't enrolled in
- Users can drop courses at any time

### 2. Enhanced Admin Dashboard
- Complete user management system
- Admin can view all users with details (name, email, role, join date, status)
- Delete user functionality (with cascade unenrollment)
- Statistics showing total users, admins, and regular users
- User status indicators

### 3. Improved Course Management

#### For Admins:
- **Create Courses**: Full CRUD with enhanced form
  - Subject selection
  - Course title, description, instructor
  - Date range validation
  - Maximum character limits
- **Edit Courses**: Update any course information
- **Delete Courses**: Safe deletion with confirmation
- **Search & Filter**: By name, subject, or date range
- **User Enrollments**: View who enrolled in each course

#### For Users:
- **View Enrolled Courses**: See all courses you're enrolled in
- **Enroll in Courses**: Browse and add new courses
- **Drop Courses**: Remove yourself from courses with confirmation
- **Course Details**: See instructor, dates, and description

### 4. Subject Management (Admin Only)
- **Create Subjects**: Add new course categories
- **Edit Subjects**: Update subject information
- **Delete Subjects**: Remove with safety checks
- **Search Subjects**: Find subjects by name
- **Prevention**: Can't delete subjects that have courses

### 5. Class Management (Admin Only)
- **Schedule Classes**: Create class sessions for courses
- **Edit Classes**: Update class details
- **Delete Classes**: Remove class schedules
- **Filter by Date**: Find classes in date ranges
- **Location Tracking**: Store class locations

### 6. Database Schema Updates

New table added:
```sql
CREATE TABLE user_enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);
```

## Backend Modules

### New: `/backend/enrollments.php`
- `enrollCourse($userId, $courseId)` - Enroll user in course
- `unenrollCourse($userId, $courseId)` - Drop user from course
- `getUserEnrolledCourses($userId)` - Get user's enrolled courses
- `isUserEnrolled($userId, $courseId)` - Check enrollment status
- `getCourseEnrollments($courseId)` - Get students in course
- `getAvailableCoursesForUser($userId)` - Get courses to enroll

### Enhanced: `/backend/courses.php`
- Full CRUD operations with validation
- Search by name/description
- Filter by subject
- Date range search

### Enhanced: `/backend/subjects.php`
- Full CRUD with uniqueness checks
- Prevents deletion if courses exist
- Search functionality

### Enhanced: `/backend/classes.php`
- Full CRUD with date validation
- Class date within course date range
- Date range filtering

### Enhanced: `/backend/auth.php`
- Registration with email validation
- Login with password verification
- User data retrieval and management
- Delete user with cascade

## Frontend Pages

### `/frontend/login.php`
- Login form with demo credentials
- Error handling
- Redirect to dashboard if authenticated

### `/frontend/register.php`
- User registration with validation
- Password requirements display
- Success/error messaging

### `/frontend/dashboard.php`
- **Admin View**: Total users, courses, subjects
- **User View**: My enrollments, total courses, subjects
- Quick action links
- Recent courses display

### `/frontend/courses.php`
- **Admin**: Add, edit, delete, search/filter courses
- **User**: View enrolled courses, enroll in new courses, drop courses
- Responsive tables with action buttons

### `/frontend/subjects.php`
- Admin: Full CRUD for subjects
- Search subjects
- Prevent deletion of subjects with courses
- User: Browse subjects

### `/frontend/classes.php`
- Admin: Schedule, edit, delete classes
- Filter by course and date range
- Class validation within course dates

### `/frontend/users.php`
- Admin only: View all users
- Delete users (cascade unenrollment)
- User statistics
- Status indicators

### `/frontend/logout.php`
- Session destruction
- Redirect to login

## Usage Instructions

### Installation

1. **Import New Database Schema**
   ```bash
   mysql -u root course_management < sql/schema.sql
   ```
   Or manually import via phpMyAdmin (includes user_enrollments table)

2. **Restart Application**
   ```
   http://localhost/web/frontend/login.php
   ```

### For Admins

1. **Login** with: admin@example.com / Admin@123

2. **Manage Subjects**
   - Go to "Subjects" tab
   - Click "+ Add New Subject"
   - Enter subject name and description
   - Submit

3. **Create Courses**
   - Go to "Courses" tab (admin view)
   - Click "+ Add New Course"
   - Select subject, enter title, description, instructor
   - Set start and end dates
   - Submit

4. **Schedule Classes**
   - Go to "Classes" tab
   - Click "+ Add New Class"
   - Select course, date, time, location
   - Submit

5. **Manage Users**
   - Go to "Users" tab
   - View all registered users
   - Delete users if needed (auto-removes from courses)

### For Regular Users

1. **Register**
   - Go to Register page
   - Enter name, email, password
   - Submit

2. **Login**
   - Use your email and password

3. **Enroll in Courses**
   - Go to "Courses" tab
   - View "Available Courses to Enroll"
   - Click "➕ Enroll" next to desired course
   - Course appears in "My Enrolled Courses"

4. **Drop Courses**
   - Go to "Courses" tab
   - In "My Enrolled Courses" section
   - Click "❌ Drop" next to course
   - Course removed from your list

5. **View Dashboard**
   - See statistics: My Enrollments, Total Courses
   - Quick action links
   - Recent courses

## Security Features

✅ **Enrollment Validation**: Prevents duplicate enrollments
✅ **Cascade Delete**: Auto-unenroll when user deleted
✅ **Unique Constraints**: Prevents duplicate entries
✅ **Prepared Statements**: All database queries use prepared statements
✅ **XSS Protection**: Output escaping on all user data
✅ **Role-Based Access**: Admin vs user views enforced
✅ **Input Validation**: All form inputs validated
✅ **SQL Injection Prevention**: Parameterized queries throughout

## File Structure

```
web/
├── frontend/
│   ├── login.php              ✏️ Enhanced
│   ├── register.php           ✏️ Enhanced
│   ├── dashboard.php          ✏️ Enhanced
│   ├── courses.php            ✨ NEW enrollment feature
│   ├── subjects.php           ✏️ Enhanced UI
│   ├── classes.php            ✏️ Enhanced UI
│   ├── users.php              ✏️ Enhanced management
│   └── logout.php             (unchanged)
│
├── backend/
│   ├── auth.php               (unchanged)
│   ├── session.php            (unchanged)
│   ├── subjects.php           (unchanged)
│   ├── courses.php            (unchanged)
│   ├── classes.php            (unchanged)
│   └── enrollments.php        ✨ NEW
│
├── config/
│   └── db.php                 (unchanged)
│
├── assets/
│   ├── css/style.css          (unchanged)
│   └── js/utils.js            (unchanged)
│
├── sql/
│   └── schema.sql             ✏️ Updated with user_enrollments
│
├── README.md                  (unchanged)
└── DEPLOYMENT.md              (unchanged)
```

## Legend
- ✨ NEW - Newly created
- ✏️ Enhanced - Updated with new features
- (unchanged) - No changes

## Testing Checklist

- [ ] Admin can create subjects
- [ ] Admin can edit subjects
- [ ] Admin can delete subjects (if no courses)
- [ ] Admin can create courses
- [ ] Admin can edit courses
- [ ] Admin can delete courses
- [ ] Admin can schedule classes
- [ ] Admin can view all users
- [ ] Admin can delete users
- [ ] User can register
- [ ] User can enroll in courses
- [ ] User can drop courses
- [ ] User can view enrolled courses
- [ ] User can see available courses
- [ ] Dashboard shows correct statistics
- [ ] Logout works properly

## Known Limitations

- Users cannot have duplicate enrollments (good!)
- Subjects with courses cannot be deleted (safety feature)
- Courses must have valid date ranges
- Classes must fall within course date range

## Future Enhancements

- Grade tracking
- Attendance system
- Assignment submission
- Email notifications
- Course prerequisites
- User roles beyond admin/user
- Batch imports
- Certificate generation
