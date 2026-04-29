<?php

require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middlewares/CorsMiddleware.php';
require_once __DIR__ . '/../routes/api.php';

handleCors();

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

handleApiRoutes($method, $uri);
