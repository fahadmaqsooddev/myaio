<?php

namespace App\Helpers;

class HS256Hasher
{
    public static function make($password)
    {
        // Use bcrypt with default cost (10)
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public static function check($password, $hashedPassword)
    {
        // Debug the password verification
        \Log::info('Password verification', [
            'hashed_password_length' => strlen($hashedPassword),
            'is_valid_format' => strpos($hashedPassword, '$2y$') === 0,
            'verification_result' => password_verify($password, $hashedPassword)
        ]);
        
        // Use password_verify which is compatible with bcrypt
        return password_verify($password, $hashedPassword);
    }
} 