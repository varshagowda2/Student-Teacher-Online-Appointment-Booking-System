<?php

declare(strict_types=1);

class AppointmentController
{
    public function __construct(
        private AppointmentModel $appointments,
        private Mailer $mailer
    ) {
    }

    public function book(): void
    {
        $student = Auth::requireRole(['student']);
        $data = Request::input();
        $errors = Validator::required($data, ['slot_id']);

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        try {
            $appointmentId = $this->appointments->book($student['id'], (int) $data['slot_id']);
        } catch (RuntimeException $exception) {
            Response::json(['success' => false, 'message' => $exception->getMessage()], 409);
        }

        $appointment = $this->appointments->findDetailedById($appointmentId);
        $mailSent = false;

        if ($appointment !== null) {
            $mailSent = $this->mailer->send(
                $appointment['teacher_email'],
                $appointment['teacher_name'],
                'New appointment request',
                '<p>A student has booked a new appointment slot.</p>' .
                '<p><strong>Student:</strong> ' . htmlspecialchars($appointment['student_name']) . '<br>' .
                '<strong>Date:</strong> ' . htmlspecialchars($appointment['date']) . '<br>' .
                '<strong>Time:</strong> ' . htmlspecialchars($appointment['time']) . '</p>'
            );
        }

        Response::json([
            'success' => true,
            'message' => 'Appointment booked successfully.',
            'appointment_id' => $appointmentId,
            'mail_sent' => $mailSent,
        ], 201);
    }

    public function approve(): void
    {
        $teacher = Auth::requireRole(['teacher']);
        $data = Request::input();
        $errors = Validator::required($data, ['appointment_id', 'status']);

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $allowedStatuses = ['approved', 'cancelled'];
        if (!in_array($data['status'], $allowedStatuses, true)) {
            Response::json(['success' => false, 'message' => 'Status must be approved or cancelled.'], 422);
        }

        $updated = $this->appointments->updateStatus((int) $data['appointment_id'], $teacher['id'], $data['status']);
        $mailSent = false;

        if ($updated) {
            $appointment = $this->appointments->findDetailedById((int) $data['appointment_id']);
            if ($appointment !== null) {
                $mailSent = $this->mailer->send(
                    $appointment['student_email'],
                    $appointment['student_name'],
                    'Appointment status updated',
                    '<p>Your appointment status has been updated.</p>' .
                    '<p><strong>Teacher:</strong> ' . htmlspecialchars($appointment['teacher_name']) . '<br>' .
                    '<strong>Status:</strong> ' . htmlspecialchars($data['status']) . '<br>' .
                    '<strong>Date:</strong> ' . htmlspecialchars($appointment['date']) . '<br>' .
                    '<strong>Time:</strong> ' . htmlspecialchars($appointment['time']) . '</p>'
                );
            }
        }

        Response::json([
            'success' => $updated,
            'message' => $updated ? 'Appointment updated successfully.' : 'No appointment was updated.',
            'mail_sent' => $mailSent,
        ]);
    }

    public function list(): void
    {
        $user = Auth::requireRole(['admin', 'teacher', 'student']);
        Response::json([
            'success' => true,
            'appointments' => $this->appointments->listByRole($user),
        ]);
    }
}
