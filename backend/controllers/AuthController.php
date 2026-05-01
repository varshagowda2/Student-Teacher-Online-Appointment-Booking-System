<?php

declare(strict_types=1);

class AuthController
{
    public function __construct(
        private StudentModel $students,
        private TeacherModel $teachers,
        private AdminModel $admins
    ) {
    }

    public function register(): void
    {
        $data = Request::input();
        $errors = Validator::required($data, ['name', 'email', 'password']);
        $emailError = Validator::email($data['email'] ?? null);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        if ($this->students->findByEmail($data['email']) !== null) {
            Response::json(['success' => false, 'message' => 'Email is already registered.'], 409);
        }

        $studentId = $this->students->create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
        ]);

        Response::json([
            'success' => true,
            'message' => 'Registration submitted successfully. Awaiting admin approval.',
            'student_id' => $studentId,
        ], 201);
    }

    public function login(): void
    {
        $data = Request::input();
        $errors = Validator::required($data, ['role', 'password']);

        if (($data['role'] ?? '') === 'admin') {
            $errors = array_merge($errors, Validator::required($data, ['username']));
        } else {
            $errors = array_merge($errors, Validator::required($data, ['email']));
        }

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $role = $data['role'];
        $user = null;

        if ($role === 'student') {
            $user = $this->students->findByEmail(strtolower(trim($data['email'])));
            if ($user !== null && $user['status'] !== 'approved') {
                Response::json(['success' => false, 'message' => 'Student account is not approved yet.'], 403);
            }
        } elseif ($role === 'teacher') {
            $user = $this->teachers->findByEmail(strtolower(trim($data['email'])));
        } elseif ($role === 'admin') {
            $user = $this->admins->findByUsername(trim($data['username']));
        }

        if ($user === null || !password_verify($data['password'], $user['password'])) {
            Response::json(['success' => false, 'message' => 'Invalid login credentials.'], 401);
        }

        Auth::login($user);

        Response::json([
            'success' => true,
            'message' => 'Login successful.',
            'user' => Auth::user(),
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        Response::json(['success' => true, 'message' => 'Logged out successfully.']);
    }
}
