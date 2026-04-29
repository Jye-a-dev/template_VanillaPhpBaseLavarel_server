<?php

require_once __DIR__ . '/../services/UserService.php';

class UserController
{
    public static function index(): void
    {
        $users = UserService::getAll();

        jsonResponse([
            'message' => 'Users fetched successfully',
            'data' => $users,
        ]);
    }

    public static function show(int $id): void
    {
        $user = UserService::findById($id);

        if ($user === null) {
            jsonResponse([
                'message' => 'User not found',
            ], 404);
        }

        jsonResponse([
            'message' => 'User fetched successfully',
            'data' => $user,
        ]);
    }
}
