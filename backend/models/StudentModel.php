<?php

declare(strict_types=1);

class StudentModel
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO students (name, email, password, status) VALUES (:name, :email, :password, 'pending')"
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $student = $stmt->fetch();

        if (!$student) {
            return null;
        }

        return [
            'id' => (int) $student['id'],
            'role' => 'student',
            'name' => $student['name'],
            'email' => $student['email'],
            'status' => $student['status'],
            'password' => $student['password'],
        ];
    }

    public function pending(): array
    {
        $stmt = $this->db->query("SELECT id, name, email, status, created_at FROM students WHERE status = 'pending' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
