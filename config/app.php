<?php

declare(strict_types=1);

return [
    'app_name' => 'Student-Teacher Online Appointment Booking System',
    'base_url' => 'http://localhost/student-teacher-booking-system',
    'session_name' => 'stabs_session',
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'your-email@example.com',
        'password' => 'your-app-password',
        'encryption' => 'tls',
        'from_email' => 'your-email@example.com',
        'from_name' => 'Appointment Booking System',
    ],
];
