<?php

namespace Src\Controllers;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class HomeController extends Controller
{
    public function index(RequestInterface $request,ResponseInterface $response ) {
        return $this->renderer->render($response, 'home.php');
    }
    public function logout(RequestInterface $request,ResponseInterface $response ) {
     session_unset();
     return $response->withHeader('Location', '/')->withStatus(302);
    }
}