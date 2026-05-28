# Web-Based Student Management System

A beginner-friendly Student Management System built with **PHP, MySQL, HTML, CSS, and XAMPP**. The project includes admin authentication, session protection, CRUD student records, search, photo upload, GPA calculation, attendance management, simple PDF report generation, and email notification support.

## Folder Structure

```text
civil-constaction-website/
├── assets/css/style.css          # Responsive professional UI styles
├── includes/
│   ├── auth.php                  # Login, logout, and session helpers
│   ├── config.php                # Database and app settings
│   ├── footer.php                # Shared page footer
│   ├── functions.php             # Validation, uploads, GPA, attendance, PDF, email helpers
│   ├── header.php                # Shared page header/navigation
│   └── student_form_fields.php   # Reusable add/edit student form fields
├── reports/                      # Generated PDF reports are saved here
├── uploads/students/             # Uploaded student photos are saved here
├── database.sql                  # MySQL database, tables, and demo admin
├── index.php                     # Redirects user based on login status
├── login.php                     # Admin login page
├── dashboard.php                 # Admin dashboard and summary cards
├── add_student.php               # Create student, grades, attendance, photo
├── view_students.php             # List/search students and generate PDF report
├── edit_student.php              # Update student, grades, attendance, photo
├── delete_student.php            # Delete student and photo
└── logout.php                    # Destroy session and log out
```

## XAMPP Setup Steps

1. Install and open **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.
3. Copy this project folder into your XAMPP `htdocs` directory. Example:
   - Windows: `C:\xampp\htdocs\student-management`
   - macOS/Linux: `/opt/lampp/htdocs/student-management`
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Create/import the database:
   - Click **Import**.
   - Select `database.sql` from this project.
   - Click **Go**.
6. Check database credentials in `includes/config.php`:
   - Default XAMPP user is usually `root`.
   - Default password is usually empty.
7. Make sure these folders are writable by PHP:
   - `uploads/students/`
   - `reports/`
8. Open the app in your browser:
   - `http://localhost/student-management/`
9. Login with the demo admin account:
   - Email: `admin@example.com`
   - Password: `Admin@12345`
10. Change the demo password in production by creating your own password hash with PHP `password_hash()` and updating the `admins` table.

## Features Included

- Admin authentication with `password_verify()`.
- Password hashing in the SQL seed data.
- Session management with protected pages.
- Student CRUD operations.
- Student search by number, name, email, or course.
- Server-side form validation.
- SQL injection prevention with PDO prepared statements.
- Student photo upload with file type and size checks.
- GPA calculation from entered grades.
- Attendance insert/update per student and date.
- Simple PDF report generation without external libraries.
- Email notification attempts using PHP `mail()`.
- Responsive mobile-friendly HTML/CSS UI.
- Comments in the PHP code to support learning.

## Notes for Email Notifications

PHP `mail()` requires a mail server configuration. In XAMPP, configure SMTP settings in `php.ini` or use a local mail testing tool such as MailHog. If mail is not configured, student records still save successfully, but emails may not send.

## Security Notes

This app is suitable for learning and local assignments. Before production use, add CSRF tokens, HTTPS, stricter role permissions, stronger logging, and a proper mail service.
