<?php

declare(strict_types=1);

$appConfig = require __DIR__ . '/../config/app.php';
$dbConfig = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Request.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/services/Mailer.php';
require_once __DIR__ . '/models/AdminModel.php';
require_once __DIR__ . '/models/TeacherModel.php';
require_once __DIR__ . '/models/StudentModel.php';
require_once __DIR__ . '/models/AppointmentModel.php';
require_once __DIR__ . '/models/MessageModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/TeacherController.php';
require_once __DIR__ . '/controllers/AppointmentController.php';
require_once __DIR__ . '/controllers/MessageController.php';
require_once __DIR__ . '/controllers/AdminController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name($appConfig['session_name']);
    session_start();
}

$database = new Database($dbConfig);
$pdo = $database->connect();
$mailer = new Mailer($appConfig['smtp']);

$container = [
    'config' => $appConfig,
    'db' => $pdo,
    'mailer' => $mailer,
];
