<?php

declare(strict_types=1);

class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

        if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }

        return '/' . trim($path, '/');
    }

    public static function json(): array
    {
        $input = file_get_contents('php://input') ?: '';
        if ($input === '') {
            return [];
        }

        $decoded = json_decode($input, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function input(): array
    {
        if (self::method() === 'GET') {
            return $_GET;
        }

        $json = self::json();
        if ($json !== []) {
            return $json;
        }

        parse_str(file_get_contents('php://input') ?: '', $parsedBody);
        return $parsedBody !== [] ? $parsedBody : $_POST;
    }
}
