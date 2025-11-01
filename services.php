<?php

use Pimple\Container;
use App\Service\TicketService;
use App\Repository\TicketRepository;
use App\Security\Authenticator;

$container = new Container();

// Register services
$container[TicketService::class] = function ($c) {
    return new TicketService($c[TicketRepository::class]);
};

$container[TicketRepository::class] = function ($c) {
    // Assuming you have a database connection here
    return new TicketRepository($c['db_connection']);
};

$container[Authenticator::class] = function ($c) {
    return new Authenticator($c['user_provider']);
};

// Add more services as needed

return $container;