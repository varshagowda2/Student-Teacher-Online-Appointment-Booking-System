<?php

declare(strict_types=1);

class AdminModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, password FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if (!$admin) {
            return null;
        }

        return [
            'id' => (int) $admin['id'],
            'role' => 'admin',
            'name' => $admin['username'],
            'email' => $admin['username'] . '@admin.local',
            'password' => $admin['password'],
        ];
    }

    public function summary(): array
    {
        return [
            'students' => (int) $this->db->query('SELECT COUNT(*) FROM students')->fetchColumn(),
            'teachers' => (int) $this->db->query('SELECT COUNT(*) FROM teachers')->fetchColumn(),
            'appointments' => (int) $this->db->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
            'pending_students' => (int) $this->db->query("SELECT COUNT(*) FROM students WHERE status = 'pending'")->fetchColumn(),
        ];
    }

    public function updateStudentStatus(int $studentId, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE students SET status = :status WHERE id = :id');
        return $stmt->execute([
            'status' => $status,
            'id' => $studentId,
        ]);
    }
}
