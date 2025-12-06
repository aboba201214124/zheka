<?php

namespace Src\Controllers\Cruds;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class ApartmentsController extends Controller
{
    public function index(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        $apartments = ORM::forTable('apartments')->findMany();
        return $this->renderer->render($response, '/apartmentsCrud/index.php',[
            'apartments' => $apartments
        ]);
    }
    public function create(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        return $this->renderer->render($response, '/apartmentsCrud/create.php');
    }
    public function store(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        ORM::forTable('apartments')->create([
            'room_count' => $request->getParsedBody()['roomCount'],
            'floor' => $request->getParsedBody()['floor'],
            'price' => $request->getParsedBody()['price'],
            'img' => $request->getParsedBody()['img'],
        ])->save();

        return $response->withHeader('Location', '/apartments')->withStatus(302);
    }
    public function edit(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    ) {
        $id = $args['id'];
        $apartments = ORM::forTable('apartments')->findOne($id);
        return $this->renderer->render($response, 'apartmentsCrud/edit.php', [
            'complex' => $apartments
        ]);
    }
    public function update(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        $apartments = ORM::forTable('apartments')->findOne($id);
        $apartments->set([
            'room_count' => $request->getParsedBody()['roomCount'],
            'floor' => $request->getParsedBody()['floor'],
            'price' => $request->getParsedBody()['price'],
            'img' => $request->getParsedBody()['img'],
        ])->save();

        return $response->withHeader('Location', '/apartments')->withStatus(302);
    }
    public function delete(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        ORM::forTable('apartments')->findOne($id)->delete();
        return $response->withHeader('Location', '/apartments')->withStatus(302);
    }
}