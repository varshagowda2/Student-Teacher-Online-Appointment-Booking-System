# Student-Teacher Online Appointment Booking System

This project is a modular Core PHP + MySQL application for XAMPP 8.1 with Bootstrap-based frontend pages and an AngularJS admin dashboard.

## Generated Deliverables

- MySQL schema in `database/schema.sql`
- Core PHP backend in `backend/` with REST-style routing in `api/index.php`
- AngularJS admin panel in `frontend/admin-dashboard.html` and `frontend/assets/js/admin-app.js`
- Bootstrap frontend pages in `frontend/`
- Integration and verification steps below

## Step-by-Step Integration Guide

1. Copy this folder into `C:\xampp\htdocs\student-teacher-booking-system`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Confirm `config/database.php` matches your MySQL username, password, port, and database name.
5. Visit `http://localhost/student-teacher-booking-system/database/seed_admin.php` once to generate the default admin with bcrypt.
6. If you want SMTP notifications, run Composer in the project root to install PHPMailer, then update `config/app.php` with your SMTP host, username, password, port, and encryption.
7. Open `http://localhost/student-teacher-booking-system/frontend/`.
8. Log in as admin and create teacher accounts.
9. Register a student account, then approve it from the admin dashboard.
10. Log in as a teacher and create appointment slots.
11. Log in as the approved student and book a slot.
12. Log back in as the teacher to approve or cancel the appointment.

## Default Admin

- Username: `admin`
- Password: `admin123`

## Main API Endpoints

- `POST /api/register`
- `POST /api/login`
- `GET /api/teachers`
- `POST /api/book-appointment`
- `POST /api/approve-appointment`
- `POST /api/send-message`
- `GET /api/appointments`

## End-to-End Verification Checklist

- Import schema without SQL errors.
- `database/seed_admin.php` should print the admin seed success message.
- `POST /api/login` should return JSON with `success: true` for valid credentials.
- Admin can approve a student and add a teacher.
- Teacher can create a slot through `POST /api/teacher/slots`.
- Student can view slots through `GET /api/teachers` and book through `POST /api/book-appointment`.
- Teacher can update booking status through `POST /api/approve-appointment`.
- If PHPMailer is installed and SMTP is configured, booking and status-change emails should send and `mail_sent` should be `true`.
