<?php

namespace Src\Controllers\Cruds;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class ComplexController extends Controller
{
    public function index(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        $complexs = ORM::forTable('complexs')->findMany();
        $user = ORM::forTable('users')->findOne($_SESSION['user_id']);
        return $this->renderer->render($response, '/complexCrud/index.php',[
            'complexs' =>$complexs,
            'user' => $user
        ]);
    }
    public function create(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        return $this->renderer->render($response, '/complexCrud/create.php');
    }
    public function store(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        ORM::forTable('complexs')->create([
            'name' => $request->getParsedBody()['name'],
            'address' => $request->getParsedBody()['address'],
            'coordinates' => $request->getParsedBody()['coordinates'],
            'slug' => $this->generateSlug()
        ])->save();

        return $response->withHeader('Location', '/complex')->withStatus(302);
    }
    public function edit(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    ) {
        $id = $args['id'];
        $complex = ORM::forTable('complexs')->findOne($id);
        return $this->renderer->render($response, 'complexCrud/edit.php', [
            'complex' => $complex
        ]);
    }
    public function update(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        $complex = ORM::forTable('complexs')->findOne($id);
        $complex->set([
            'name' => $request->getParsedBody()['name'],
            'address' => $request->getParsedBody()['address'],
            'coordinates' => $request->getParsedBody()['coordinates'],
        ])->save();

        return $response->withHeader('Location', '/complex')->withStatus(302);
    }
    public function delete(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        ORM::forTable('complexs')->findOne($id)->delete();
        return $response->withHeader('Location', '/complex')->withStatus(302);
    }
}