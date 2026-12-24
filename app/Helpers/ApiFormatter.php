public static function filterSensitiveData(array $data = []): array
{
    foreach (['password', 'password_confirmation', 'token', 'api_key', 'secret'] as $field) {
        if (array_key_exists($field, $data)) {
            $data[$field] = '[FILTERED]';
        }
    }
    return $data;
}