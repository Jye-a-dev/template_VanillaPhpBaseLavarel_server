<?php

class User
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@example.com',
            ],
            [
                'id' => 2,
                'name' => 'User',
                'email' => 'user@example.com',
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        foreach (self::all() as $user) {
            if ($user['id'] === $id) {
                return $user;
            }
        }

        return null;
    }
}
