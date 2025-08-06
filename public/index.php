<?php
require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// For testing env variables
// echo $_ENV['TEST_MESSAGE']  . PHP_EOL;
// exit;

use Slim\Factory\AppFactory;

$app = AppFactory::create();

$app->get('/', function ($request, $response, $args) {
    $response->getBody()->write("Welcome to Chess Blog, Mårten!");
    return $response;
});

$app->run();
