<?php

namespace Src\Controllers\Auth;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class RegisterController extends Controller
{
    public function registerPage(RequestInterface $request, ResponseInterface $response) {
        return $this->renderer->render($response, '/auth/register.php');
    }
    public function register (RequestInterface $request, ResponseInterface $response) {
        $login = $request->getParsedBody()['login'];
        $password = $request->getParsedBody()['password'];
        $user = ORM::forTable('users')->where('login', $login)->findOne();
        if(!$user){
            ORM::forTable('users')->create([
                'login' => $login,
                'password' => $password
            ])->save();
            return $response->withHeader('Location', '/login')->withStatus(302);
        } else {
            return $response->withHeader('Location', '/register')->withStatus(302);
        }

    }
}