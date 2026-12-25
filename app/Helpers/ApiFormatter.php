<?php

namespace App\Helpers;

class ApiFormatter
{
    public static function createJson($code = null, $message = null, $data = null): array
    {
        return ['code' => $code, 'message' => $message, 'data' => $data];
    }

    public static function filterSensitiveData(array $data = []): array
    {
        foreach (['password', 'password_confirmation', 'token', 'api_key', 'secret'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = '[FILTERED]';
            }
        }

        return $data;
    }
}