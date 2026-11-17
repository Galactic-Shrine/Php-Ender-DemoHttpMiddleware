<?php
declare(strict_types=1);
namespace App\Controller;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\JsonResponse;
final class ApiController
{
    public function Hello(Request $Request, array $Parameters): JsonResponse
    {
        return new JsonResponse(['message' => 'Hello ' . $Parameters['name']]);
    }
    public function Health(): JsonResponse { return new JsonResponse(['status' => 'up']); }
}
