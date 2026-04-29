<?php

require_once __DIR__ . '/../models/User.php';

class UserService
{
    public static function getAll(): array
    {
        return User::all();
    }

    public static function findById(int $id): ?array
    {
        return User::find($id);
    }
}
