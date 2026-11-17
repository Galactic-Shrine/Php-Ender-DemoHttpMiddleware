<?php
declare(strict_types=1);
namespace App\EventSubscriber;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\Response;
use GalacticShrine\Ender\HttpKernel\MiddlewareInterface;
use GalacticShrine\Ender\HttpKernel\RequestHandlerInterface;
final class RuntimeHeaderMiddleware implements MiddlewareInterface
{
    public function Process(Request $Request, RequestHandlerInterface $Next): Response
    {
        return $Next->Handle($Request)->WithHeader('x-ender-runtime', 'http');
    }
}
