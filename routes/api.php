<?php

require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../config/database.php';

function handleApiRoutes(string $method, string $uri): void
{
    if ($method === 'GET' && $uri === '/') {
        jsonResponse([
            'message' => 'Pure PHP API is running',
            'status' => 'ok',
        ]);
    }

    if ($method === 'GET' && $uri === '/api/users') {
        UserController::index();
    }

    if ($method === 'GET' && preg_match('#^/api/users/(\d+)$#', $uri, $matches)) {
        UserController::show((int) $matches[1]);
    }

    if ($method === 'GET' && $uri === '/api/database') {
        $status = databaseStatus();

        jsonResponse([
            'message' => $status['connected'] ? 'Database is connected' : 'Database connection failed',
            'data' => $status,
        ], $status['connected'] ? 200 : 500);
    }

    jsonResponse([
        'message' => 'Route not found',
    ], 404);
}
