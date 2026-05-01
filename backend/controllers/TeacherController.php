<?php

declare(strict_types=1);

class TeacherController
{
    public function __construct(private TeacherModel $teachers)
    {
    }

    public function index(): void
    {
        Response::json([
            'success' => true,
            'teachers' => $this->teachers->all(Request::input()),
            'slots' => $this->teachers->availableSlots(isset($_GET['teacher_id']) ? (int) $_GET['teacher_id'] : null),
        ]);
    }

    public function createSlot(): void
    {
        $teacher = Auth::requireRole(['teacher']);
        $data = Request::input();
        $errors = Validator::required($data, ['date', 'time']);

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $slotId = $this->teachers->createSlot($teacher['id'], $data);

        Response::json([
            'success' => true,
            'message' => 'Appointment slot created successfully.',
            'slot_id' => $slotId,
        ], 201);
    }
}
