<?php

$routes = [
    '/' => 'controllers/homepage.php',
    '/work' => 'controllers/work.php',
    '/about' => 'controllers/about.php',
    '/contact' => 'controllers/contact.php'
];

function route($value, $routes)
{
    if (array_key_exists($value, $routes)) {
        require_once $routes[$value];
    } else {
        notFound(404);
    }
}

function notFound($status)
{
    http_response_code($status);
    require_once 'views/notFound.view.php';
    die;
}

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

route($uri, $routes);