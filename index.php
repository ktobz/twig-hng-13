<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Controller\LandingController;
use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\TicketController;

$request = Request::createFromGlobals();
$response = new Response();

$controller = null;

switch ($request->getPathInfo()) {
    case '/':
        $controller = new LandingController();
        $response = $controller->index();
        break;
    case '/login':
        $controller = new AuthController();
        $response = $controller->login($request);
        break;
    case '/register':
        $controller = new AuthController();
        $response = $controller->register($request);
        break;
    case '/dashboard':
        $controller = new DashboardController();
        $response = $controller->index();
        break;
    case '/tickets':
        $controller = new TicketController();
        $response = $controller->index();
        break;
    case (preg_match('/^\/tickets\/view\/\d+$/', $request->getPathInfo()) ? true : false):
        $controller = new TicketController();
        $response = $controller->view($request);
        break;
    case '/tickets/create':
        $controller = new TicketController();
        $response = $controller->create($request);
        break;
    case (preg_match('/^\/tickets\/edit\/\d+$/', $request->getPathInfo()) ? true : false):
        $controller = new TicketController();
        $response = $controller->edit($request);
        break;
    case (preg_match('/^\/tickets\/delete\/\d+$/', $request->getPathInfo()) ? true : false):
        $controller = new TicketController();
        $response = $controller->delete($request);
        break;
    default:
        $response->setContent('404 Not Found');
        $response->setStatusCode(Response::HTTP_NOT_FOUND);
        break;
}

$response->send();