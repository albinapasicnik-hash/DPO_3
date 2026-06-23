<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Controller\AuthController;
use App\Controller\BookController;
use App\Controller\HomeController;

$session = new Session();
$session->start();

$request = Request::createFromGlobals();
$uri = $request->getPathInfo();

// Маршрутизируем запросы к соответствующим контроллерам
if ($uri === '/' || $uri === '/home') {
    $controller = new HomeController();
    $controller->index($request, $session);
} elseif ($uri === '/login') {
    $controller = new AuthController();
    $controller->login($request, $session);
} elseif ($uri === '/logout') {
    $controller = new AuthController();
    $controller->logout($session);
} elseif ($uri === '/book/add') {
    $controller = new BookController();
    $controller->add($request, $session);
} elseif (preg_match('#^/book/edit/(\d+)$#', $uri, $matches)) {
    $controller = new BookController();
    $controller->edit($request, $session, (int)$matches[1]);
} elseif (preg_match('#^/book/delete/(\d+)$#', $uri, $matches)) {
    $controller = new BookController();
    $controller->delete($request, $session, (int)$matches[1]);
} else {
    http_response_code(404);
    echo "404 Not Found";
}