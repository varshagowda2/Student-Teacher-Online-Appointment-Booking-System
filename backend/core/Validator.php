<?php

declare(strict_types=1);

class Validator
{
    public static function required(array $data, array $fields): array
    {
        $errors = [];
        foreach ($fields as $field) {
            $value = $data[$field] ?? null;
            if ($value === null || $value === '') {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }

        return $errors;
    }

    public static function email(?string $value, string $field = 'email'): ?string
    {
        if ($value === null || filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        return ucfirst($field) . ' must be a valid email address.';
    }
}
