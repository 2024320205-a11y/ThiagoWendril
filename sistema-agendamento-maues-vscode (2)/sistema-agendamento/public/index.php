<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/app.php';
require APP_ROOT . '/core/Database.php';
require APP_ROOT . '/core/Session.php';
require APP_ROOT . '/core/Auth.php';
require APP_ROOT . '/core/Validator.php';
require APP_ROOT . '/core/Router.php';
require APP_ROOT . '/shared/helpers/functions.php';

Session::start();
$router = new Router();
$router->get('/', function () { render('home'); });
foreach (glob(APP_ROOT . '/modules/*/routes.php') as $routeFile) require $routeFile;
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
