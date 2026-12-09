<?php

namespace App\Validators;

class InputValidator implements ValidatorInterface
{
    public function validate(array $data): array
    {
        $errors = [];
        foreach ($data as $key => $value) {
            if (is_string($value) && trim($value) === '') {
                $errors[$key] = "Truong {$key} khong duoc de trong.";
            }
        }
        return $errors;
    }

    public static function sanitizeString(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
