<?php
declare(strict_types=1);
return [
    App\EventSubscriber\RuntimeHeaderMiddleware::class => ['class' => App\EventSubscriber\RuntimeHeaderMiddleware::class],
    App\Controller\ApiController::class => ['class' => App\Controller\ApiController::class],
];
