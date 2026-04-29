# Online Course Management System

A plain PHP, MySQL, HTML/CSS/JavaScript online course management system designed for XAMPP.

## Project Structure

- `/frontend` - UI pages
- `/backend` - PHP logic and controllers
- `/config` - Database connection and shared config
- `/assets` - CSS, JS, and frontend resources
- `/sql` - Database schema and seed files

## Features

- User registration and login
- Role-based admin and user access
- CRUD for courses, subjects, and classes
- Search and filter courses
- Date-based course search
- Secure inputs with prepared statements and output escaping

## Setup

1. Copy the project into `C:\xampp\htdocs\web`
2. Start Apache and MySQL in XAMPP
3. Create a MySQL database: `course_management`
4. Import `/sql/schema.sql`
5. Configure `/config/db.php` if needed
6. Open `http://localhost/web/frontend/login.php`

## Default Admin

- Email: admin@example.com
- Password: Admin@123

## Notes

- This application uses plain PHP and MySQLi with no frameworks.
- All forms validate inputs and use secure password hashing.
