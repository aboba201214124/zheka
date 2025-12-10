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
        $apartments = ORM::forTable('apartments')
            ->select('apartments.*')
            ->select('builds.name', 'build_name')
            ->join('builds', ['builds.id', '=', 'apartments.build_id'])
            ->findMany();
        $user = ORM::forTable('users')->findOne($_SESSION['user_id']);
        return $this->renderer->render($response, '/apartmentsCrud/index.php',[
            'apartments' => $apartments,
            'user' => $user
        ]);
    }
    public function create(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        $builds = ORM::forTable('builds')->findMany();
        return $this->renderer->render($response, '/apartmentsCrud/create.php', [
            'builds' => $builds
        ]);
    }
    public function store(
        RequestInterface $request,
        ResponseInterface $response
    ) {
        $upload = $_FILES['img']['name'];
        $target = "img/" .basename($_FILES['img']['name']);
        move_uploaded_file($_FILES["img"]["tmp_name"], $target);
        $img = ORM::forTable('img')->create([
            'path' => "/img/" . $upload,
        ]);
        $img->save();
        $apartment = ORM::forTable('apartments')->create([
            'room_count' => $request->getParsedBody()['roomCount'],
            'floor' => $request->getParsedBody()['floor'],
            'price' => $request->getParsedBody()['price'],
            'build_id' => $request->getParsedBody()['build_id'],
        ]);
        $apartment->save();
        ORM::forTable('apartment_imgs')->create([
            'apartment_id' => $apartment->id,
            'img_id' => $img->id
        ])->save();

        return $response->withHeader('Location', '/apartments')->withStatus(302);
    }
    public function edit(
        RequestInterface $request,
        ResponseInterface $response,
        Array $args
    ) {
        $builds = ORM::forTable('builds')->findMany();
        $id = $args['id'];
        $apartment = ORM::forTable('apartments')->findOne($id);
        return $this->renderer->render($response, 'apartmentsCrud/edit.php', [
            'apartment' => $apartment,
            'builds' => $builds
        ]);
    }
    public function update(
        RequestInterface $request,
        ResponseInterface $response,
        array $args
    ) {
        $upload = $_FILES['img']['name'];
        $target = "img/" .basename($_FILES['img']['name']);
        move_uploaded_file($_FILES["img"]["tmp_name"], $target);
        $img = ORM::forTable('layouts')->create([
            'img' => "/img/" . $upload,
        ]);
        $img->save();
        $id = $args['id'];
        $apartments = ORM::forTable('apartments')->findOne($id);
        $apartments->set([
            'room_count' => $request->getParsedBody()['roomCount'],
            'floor' => $request->getParsedBody()['floor'],
            'price' => $request->getParsedBody()['price'],
            'img' => $img->id,
            'build_id' => $request->getParsedBody()['build_id']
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