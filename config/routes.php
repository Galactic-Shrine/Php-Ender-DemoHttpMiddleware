<?php
declare(strict_types=1);
return [
    'hello' => ['path' => '/api/hello/{name}', 'controller' => [App\Controller\ApiController::class, 'Hello']],
    'health' => ['path' => '/health/live', 'controller' => [App\Controller\ApiController::class, 'Health']],
];
