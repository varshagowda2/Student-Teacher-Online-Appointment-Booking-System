<?php

declare(strict_types=1);

class TeacherModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM teachers WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $teacher = $stmt->fetch();

        if (!$teacher) {
            return null;
        }

        return [
            'id' => (int) $teacher['id'],
            'role' => 'teacher',
            'name' => $teacher['name'],
            'email' => $teacher['email'],
            'password' => $teacher['password'],
        ];
    }

    public function all(array $filters = []): array
    {
        $sql = 'SELECT id, name, department, subject, email, phone FROM teachers WHERE 1 = 1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND (name LIKE :search OR department LIKE :search OR subject LIKE :search)';
            $params['search'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['department'])) {
            $sql .= ' AND department = :department';
            $params['department'] = $filters['department'];
        }

        if (!empty($filters['subject'])) {
            $sql .= ' AND subject = :subject';
            $params['subject'] = $filters['subject'];
        }

        $sql .= ' ORDER BY name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO teachers (name, department, subject, email, phone, password) VALUES (:name, :department, :subject, :email, :phone, :password)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'department' => $data['department'],
            'subject' => $data['subject'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = 'name = :name, department = :department, subject = :subject, email = :email, phone = :phone';
        $params = [
            'id' => $id,
            'name' => $data['name'],
            'department' => $data['department'],
            'subject' => $data['subject'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ];

        if (!empty($data['password'])) {
            $fields .= ', password = :password';
            $params['password'] = $data['password'];
        }

        $stmt = $this->db->prepare("UPDATE teachers SET {$fields} WHERE id = :id");
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM teachers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function createSlot(int $teacherId, array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO appointment_slots (teacher_id, slot_date, slot_time, status) VALUES (:teacher_id, :slot_date, :slot_time, 'available')"
        );
        $stmt->execute([
            'teacher_id' => $teacherId,
            'slot_date' => $data['date'],
            'slot_time' => $data['time'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function availableSlots(?int $teacherId = null): array
    {
        $sql = 'SELECT s.id, s.teacher_id, s.slot_date, s.slot_time, t.name AS teacher_name, t.department, t.subject
                FROM appointment_slots s
                INNER JOIN teachers t ON t.id = s.teacher_id
                WHERE s.status = :status';
        $params = ['status' => 'available'];

        if ($teacherId !== null) {
            $sql .= ' AND s.teacher_id = :teacher_id';
            $params['teacher_id'] = $teacherId;
        }

        $sql .= ' ORDER BY s.slot_date ASC, s.slot_time ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
