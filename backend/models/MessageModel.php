<?php

declare(strict_types=1);

class MessageModel
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (sender_id, sender_role, receiver_id, receiver_role, message, timestamp) VALUES (:sender_id, :sender_role, :receiver_id, :receiver_role, :message, NOW())'
        );
        $stmt->execute([
            'sender_id' => $data['sender_id'],
            'sender_role' => $data['sender_role'],
            'receiver_id' => $data['receiver_id'],
            'receiver_role' => $data['receiver_role'],
            'message' => $data['message'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function inbox(array $user): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, sender_id, sender_role, receiver_id, receiver_role, message, timestamp
             FROM messages
             WHERE receiver_id = :receiver_id AND receiver_role = :receiver_role
             ORDER BY timestamp DESC'
        );
        $stmt->execute([
            'receiver_id' => $user['id'],
            'receiver_role' => $user['role'],
        ]);

        return $stmt->fetchAll();
    }
}
