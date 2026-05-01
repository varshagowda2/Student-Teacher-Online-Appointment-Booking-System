<?php

declare(strict_types=1);

class AdminController
{
    public function __construct(
        private AdminModel $admins,
        private TeacherModel $teachers,
        private StudentModel $students,
        private AppointmentModel $appointments
    ) {
    }

    public function dashboard(): void
    {
        Auth::requireRole(['admin']);
        Response::json([
            'success' => true,
            'summary' => $this->admins->summary(),
            'pending_students' => $this->students->pending(),
            'teachers' => $this->teachers->all(),
            'appointments' => $this->appointments->listByRole(['role' => 'admin', 'id' => 0]),
        ]);
    }

    public function saveTeacher(?int $id = null): void
    {
        Auth::requireRole(['admin']);
        $data = Request::input();
        $required = ['name', 'department', 'subject', 'email', 'phone'];
        if ($id === null) {
            $required[] = 'password';
        }

        $errors = Validator::required($data, $required);
        $emailError = Validator::email($data['email'] ?? null);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $payload = [
            'name' => trim($data['name']),
            'department' => trim($data['department']),
            'subject' => trim($data['subject']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'password' => !empty($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : null,
        ];

        if ($id === null) {
            $teacherId = $this->teachers->create($payload);
            Response::json(['success' => true, 'message' => 'Teacher created successfully.', 'teacher_id' => $teacherId], 201);
        }

        $updated = $this->teachers->update($id, $payload);
        Response::json(['success' => $updated, 'message' => 'Teacher updated successfully.']);
    }

    public function deleteTeacher(int $id): void
    {
        Auth::requireRole(['admin']);
        $deleted = $this->teachers->delete($id);
        Response::json(['success' => $deleted, 'message' => 'Teacher deleted successfully.']);
    }

    public function updateStudentStatus(): void
    {
        Auth::requireRole(['admin']);
        $data = Request::input();
        $errors = Validator::required($data, ['student_id', 'status']);

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $status = $data['status'];
        if (!in_array($status, ['approved', 'rejected'], true)) {
            Response::json(['success' => false, 'message' => 'Status must be approved or rejected.'], 422);
        }

        $updated = $this->admins->updateStudentStatus((int) $data['student_id'], $status);
        Response::json(['success' => $updated, 'message' => 'Student status updated successfully.']);
    }
}
