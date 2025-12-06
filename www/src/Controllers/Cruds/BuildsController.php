<?php

namespace Src\Controllers\Cruds;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class BuildsController extends Controller
{
    public function index(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        $builds = ORM::forTable('builds')->findMany();
        return $this->renderer->render($response, '/buildsCrud/index.php',[
            'builds' => $builds
        ]);
    }
    public function create(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        return $this->renderer->render($response, '/buildsCrud/create.php');
    }
    public function store(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        ORM::forTable('builds')->create([
            'name' => $request->getParsedBody()['name'],
            'floor_counts' => $request->getParsedBody()['floorCounts'],
            'date_pass' => $request->getParsedBody()['datePass'],
        ])->save();

        return $response->withHeader('Location', '/builds')->withStatus(302);
    }
    public function edit(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    ) {
        $id = $args['id'];
        $builds = ORM::forTable('builds')->findOne($id);
        return $this->renderer->render($response, '/buildsCrud/edit.php', [
            'builds' => $builds
        ]);
    }
    public function update(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        $builds = ORM::forTable('builds')->findOne($id);
        $builds->set([
            'name' => $request->getParsedBody()['name'],
            'floor_counts' => $request->getParsedBody()['floorCounts'],
            'date_pass' => $request->getParsedBody()['datePass'],
        ])->save();

        return $response->withHeader('Location', '/builds')->withStatus(302);
    }
    public function delete(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $id = $args['id'];
        ORM::forTable('builds')->findOne($id)->delete();
        return $response->withHeader('Location', '/builds')->withStatus(302);
    }
}