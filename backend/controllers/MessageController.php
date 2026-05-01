<?php

declare(strict_types=1);

class MessageController
{
    public function __construct(private MessageModel $messages)
    {
    }

    public function send(): void
    {
        $sender = Auth::requireRole(['student', 'teacher']);
        $data = Request::input();
        $errors = Validator::required($data, ['receiver_id', 'receiver_role', 'message']);

        if ($errors !== []) {
            Response::json(['success' => false, 'errors' => $errors], 422);
        }

        $messageId = $this->messages->create([
            'sender_id' => $sender['id'],
            'sender_role' => $sender['role'],
            'receiver_id' => (int) $data['receiver_id'],
            'receiver_role' => $data['receiver_role'],
            'message' => trim($data['message']),
        ]);

        Response::json([
            'success' => true,
            'message' => 'Message sent successfully.',
            'message_id' => $messageId,
        ], 201);
    }

    public function inbox(): void
    {
        $user = Auth::requireRole(['student', 'teacher']);
        Response::json([
            'success' => true,
            'messages' => $this->messages->inbox($user),
        ]);
    }
}
