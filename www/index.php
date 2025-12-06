<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use Src\Controllers\Cruds\ApartmentsController;
use Src\Controllers\Cruds\BuildsController;
use Src\Controllers\Cruds\ComplexController;
use Src\Controllers\HomeController;

require __DIR__ . '/vendor/autoload.php';

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

$container->set(PhpRenderer::class, function () {
    return new PhpRenderer(__DIR__ . '/templates');
});

ORM::configure('mysql:host=database;dbname=docker');
ORM::configure('username', 'root');
ORM::configure('password', 'tiger');

$app->get('/', [HomeController::class, 'index']);

$app->get('/apartments', [ApartmentsController::class, 'index']);
$app->get('/apartments/create', [ApartmentsController::class, 'create']);
$app->post('/apartments/create', [ApartmentsController::class, 'store']);
$app->get('/apartments/edit/{id}', [ApartmentsController::class, 'edit']);
$app->post('/apartments/edit/{id}', [ApartmentsController::class, 'update']);
$app->get('/apartments/delete/{id}', [ApartmentsController::class, 'delete']);

$app->get('/builds', [BuildsController::class, 'index']);
$app->get('/builds/create', [BuildsController::class, 'create']);
$app->post('/builds/create', [BuildsController::class, 'store']);
$app->get('/builds/edit/{id}', [BuildsController::class, 'edit']);
$app->post('/builds/edit/{id}', [BuildsController::class, 'update']);
$app->get('/builds/delete/{id}', [BuildsController::class, 'delete']);

$app->get('/complex', [ComplexController::class, 'index']);
$app->get('/complex/create', [ComplexController::class, 'create']);
$app->post('/complex/create', [ComplexController::class, 'store']);
$app->get('/complex/edit/{id}', [ComplexController::class, 'edit']);
$app->post('/complex/edit/{id}', [ComplexController::class, 'update']);
$app->get('/complex/delete/{id}', [ComplexController::class, 'delete']);


$app->run();
