<?php

declare(strict_types=1);

class AppointmentModel
{
    public function __construct(private PDO $db)
    {
    }

    public function book(int $studentId, int $slotId): int
    {
        $this->db->beginTransaction();

        $slotStmt = $this->db->prepare(
            "SELECT id, teacher_id, slot_date, slot_time FROM appointment_slots WHERE id = :id AND status = 'available' FOR UPDATE"
        );
        $slotStmt->execute(['id' => $slotId]);
        $slot = $slotStmt->fetch();

        if (!$slot) {
            $this->db->rollBack();
            throw new RuntimeException('Selected appointment slot is no longer available.');
        }

        $appointmentStmt = $this->db->prepare(
            "INSERT INTO appointments (student_id, teacher_id, slot_id, date, time, status) VALUES (:student_id, :teacher_id, :slot_id, :date, :time, 'pending')"
        );
        $appointmentStmt->execute([
            'student_id' => $studentId,
            'teacher_id' => $slot['teacher_id'],
            'slot_id' => $slot['id'],
            'date' => $slot['slot_date'],
            'time' => $slot['slot_time'],
        ]);

        $updateStmt = $this->db->prepare("UPDATE appointment_slots SET status = 'booked' WHERE id = :id");
        $updateStmt->execute(['id' => $slot['id']]);

        $appointmentId = (int) $this->db->lastInsertId();
        $this->db->commit();
        return $appointmentId;
    }

    public function updateStatus(int $appointmentId, int $teacherId, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE appointments SET status = :status WHERE id = :id AND teacher_id = :teacher_id'
        );
        $stmt->execute([
            'status' => $status,
            'id' => $appointmentId,
            'teacher_id' => $teacherId,
        ]);

        $updated = $stmt->rowCount() > 0;
        if ($updated && $status === 'cancelled') {
            $slotStmt = $this->db->prepare("UPDATE appointment_slots SET status = 'available' WHERE id = (SELECT slot_id FROM appointments WHERE id = :id)");
            $slotStmt->execute(['id' => $appointmentId]);
        }

        return $updated;
    }

    public function findDetailedById(int $appointmentId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.id, a.date, a.time, a.status,
                    s.name AS student_name, s.email AS student_email,
                    t.name AS teacher_name, t.email AS teacher_email, t.department, t.subject
             FROM appointments a
             INNER JOIN students s ON s.id = a.student_id
             INNER JOIN teachers t ON t.id = a.teacher_id
             WHERE a.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $appointmentId]);
        $appointment = $stmt->fetch();
        return $appointment ?: null;
    }

    public function listByRole(array $user): array
    {
        $sql = 'SELECT a.id, a.date, a.time, a.status, a.created_at,
                       s.name AS student_name, s.email AS student_email,
                       t.name AS teacher_name, t.email AS teacher_email, t.department, t.subject
                FROM appointments a
                INNER JOIN students s ON s.id = a.student_id
                INNER JOIN teachers t ON t.id = a.teacher_id';
        $params = [];

        if ($user['role'] === 'student') {
            $sql .= ' WHERE a.student_id = :id';
            $params['id'] = $user['id'];
        } elseif ($user['role'] === 'teacher') {
            $sql .= ' WHERE a.teacher_id = :id';
            $params['id'] = $user['id'];
        }

        $sql .= ' ORDER BY a.date DESC, a.time DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
