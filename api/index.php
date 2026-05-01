<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/bootstrap.php';

$authController = new AuthController(
    new StudentModel($container['db']),
    new TeacherModel($container['db']),
    new AdminModel($container['db'])
);

$teacherController = new TeacherController(new TeacherModel($container['db']));
$appointmentController = new AppointmentController(
    new AppointmentModel($container['db']),
    $container['mailer']
);
$messageController = new MessageController(new MessageModel($container['db']));
$adminController = new AdminController(
    new AdminModel($container['db']),
    new TeacherModel($container['db']),
    new StudentModel($container['db']),
    new AppointmentModel($container['db'])
);

$method = Request::method();
$path = Request::path();

$routes = [
    'POST' => [
        '/register' => fn () => $authController->register(),
        '/login' => fn () => $authController->login(),
        '/logout' => fn () => $authController->logout(),
        '/book-appointment' => fn () => $appointmentController->book(),
        '/approve-appointment' => fn () => $appointmentController->approve(),
        '/send-message' => fn () => $messageController->send(),
        '/teacher/slots' => fn () => $teacherController->createSlot(),
        '/admin/teachers' => fn () => $adminController->saveTeacher(),
        '/admin/students/status' => fn () => $adminController->updateStudentStatus(),
    ],
    'GET' => [
        '/teachers' => fn () => $teacherController->index(),
        '/appointments' => fn () => $appointmentController->list(),
        '/messages' => fn () => $messageController->inbox(),
        '/admin/dashboard' => fn () => $adminController->dashboard(),
    ],
    'PUT' => [
        '/admin/teachers' => function () use ($adminController): void {
            $teacherId = isset($_GET['id']) ? (int) $_GET['id'] : null;
            if ($teacherId === null) {
                Response::json(['success' => false, 'message' => 'Teacher id is required.'], 422);
            }
            $adminController->saveTeacher($teacherId);
        },
    ],
    'DELETE' => [
        '/admin/teachers' => function () use ($adminController): void {
            $teacherId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            if ($teacherId <= 0) {
                Response::json(['success' => false, 'message' => 'Teacher id is required.'], 422);
            }
            $adminController->deleteTeacher($teacherId);
        },
    ],
];

if (isset($routes[$method][$path])) {
    $routes[$method][$path]();
}

Response::json([
    'success' => false,
    'message' => 'Endpoint not found.',
    'path' => $path,
    'method' => $method,
], 404);
