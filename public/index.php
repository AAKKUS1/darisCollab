<?php

session_start();

require '../src/config/config.php';
require '../vendor/autoload.php';
require SRC . 'helper.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$logged = isLoggedIn();
$router = new HotelManagerLyon2026\Router($uri);

// $public_routes = [
//     '/register',
//     '/login'
// ];

// if (!in_array($uri, $public_routes) && !$logged) {
//     header("Location: /login");
//     exit;
// } elseif (in_array($uri, $public_routes) && $logged) {
//     header("Location: /");
//     exit;
// }
$router->get('/', "UserController@index");
$router->get('/login', "UserController@login");
$router->get('/register', "UserController@register");
$router->get('/create', "UserController@create");
$router->get('/update/:id', "UserController@update");
$router->get('/delete/:id', "UserController@delete");

$router->get('/delete/:id', "ChambreController@delete");


// $router->get('/edit/:id', "LivreController@editeur");

// $router->post('/edit/:id', "LivreController@edit");
// $router->post('/livres/nouveau', "LivreController@new");

$router->run();
