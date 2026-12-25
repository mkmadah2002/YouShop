<?php
require_once '../vendor/autoload.php';
use app\core\Application;
use app\controllers\HomeController;
use app\controllers\AdminController;
$app = new Application();


$app->router->get('/',[HomeController::class,"index"]);
$app->router->get("/details",[HomeController::class,"show"]);
$app->router->get('/admin',[AdminController::class,"index"]);
$app->router->get('/addproduits',[AdminController::class,"addproduits"]);
$app->router->post('/create',[AdminController::class,"create"]);

$app->run();
