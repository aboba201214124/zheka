<?php

namespace Src\Controllers\Cruds;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class BuildsController extends Controller
{
    public function index(
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        $builds = ORM::forTable('builds')
            ->select('builds.*')
            ->select('complexs.name', 'complex_name')
            ->join('complexs', ['complexs.id', '=', 'builds.complex_id'])
            ->findMany();
        $user = ORM::forTable('users')->findOne($_SESSION['user_id']);
        return $this->renderer->render($response, '/buildsCrud/index.php', [
            'builds' => $builds,
            'user' => $user
        ]);
    }

    public function create(
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        $complexs = ORM::forTable('complexs')->findMany();
        return $this->renderer->render($response, '/buildsCrud/create.php', [
            'complexs' => $complexs
        ]);
    }

    public function store(
        RequestInterface  $request,
        ResponseInterface $response
    )
    {
        ORM::forTable('builds')->create([
            'name' => $request->getParsedBody()['name'],
            'floor_count' => $request->getParsedBody()['floorCounts'],
            'date_pass' => $request->getParsedBody()['datePass'],
            'complex_id' => $request->getParsedBody()['complexId'],
        ])->save();

        return $response->withHeader('Location', '/builds')->withStatus(302);
    }

    public function edit(
        RequestInterface  $request,
        ResponseInterface $response,
        array             $args
    )
    {
        $complexs = ORM::forTable('complexs')->findMany();
        $id = $args['id'];
        $builds = ORM::forTable('builds')->findOne($id);
        return $this->renderer->render($response, '/buildsCrud/edit.php', [
            'builds' => $builds,
            'complexs' => $complexs
        ]);
    }

    public function update(
        RequestInterface  $request,
        ResponseInterface $response,
        array             $args
    )
    {
        $id = $args['id'];
        $builds = ORM::forTable('builds')->findOne($id);
        $builds->set([
            'name' => $request->getParsedBody()['name'],
            'floor_count' => $request->getParsedBody()['floorCounts'],
            'date_pass' => $request->getParsedBody()['datePass'],
            'complex_id' => $request->getParsedBody()['complexId'],
        ])->save();

        return $response->withHeader('Location', '/builds')->withStatus(302);
    }

    public function delete(
        RequestInterface  $request,
        ResponseInterface $response,
        array             $args
    )
    {
        $id = $args['id'];
        ORM::forTable('builds')->findOne($id)->delete();
        return $response->withHeader('Location', '/builds')->withStatus(302);
    }
}