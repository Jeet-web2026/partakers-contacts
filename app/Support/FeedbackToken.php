<?php

namespace App\Support;

class FeedbackToken
{
    public static function make(array $user, int $ttl = 300): string
    {
        $payload = rtrim(strtr(base64_encode(json_encode([
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'] ?? null,
            'exp'   => time() + $ttl,
        ])), '+/', '-_'), '=');

        return $payload . '.' . hash_hmac('sha256', $payload, config('services.feedback_secret'));
    }
}
