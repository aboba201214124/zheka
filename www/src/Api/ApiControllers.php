<?php

namespace Src\Api;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class ApiControllers extends Controller
{
    public function apartmentApi(RequestInterface $request, ResponseInterface $response)
    {
        $apartments = ORM::forTable('apartments')->findArray();

        $payload = json_encode($apartments);

        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json');
    }
    public function buildingsApi(RequestInterface $request, ResponseInterface $response, array $args)
    {
        $slug = $args['slug'];
        $buildings = ORM::forTable('complexs')->where('slug', $slug)->findArray();
        $payload = json_encode($buildings[0]);
        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json');

    }
}