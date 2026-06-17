<?php

require __DIR__ . '/vendor/autoload.php';

require('model/DB.php');
require('controller/ControllerFunctions.php');
require('controller/AccessFunctions.php');
require('controller/ClientFunctions.php');

$router = new \Bramus\Router\Router();

// Inicio de definicion de rutas

// Rutas para vistas - Start
$router->get('/', function () { include("view/main/Interfaz.php"); });
$router->get('/SingIn', function () { include('view/SingIn/Interfaz.php'); });
$router->get('/SingUp', function () { include('view/SingUp/Interfaz.php'); });
$router->get('/Company', function () { include('view/Company/Interfaz.php'); });
$router->get('/SetCVData', function () { include('view/SetCVData/Interfaz.php'); });
$router->get('/Empresas', function () { include('view/Empresas/Interfaz.php'); });
$router->get('/ResetPassword', function () { include("view/ResetPassword/Base.php"); });
$router->get('/Boveda', function () { include("view/Boveda/Interfaz.php"); });
$router->get('/Trabajos', function () { include("view/Trabajos/Interfaz.php"); });
$router->get('/WorksRequests', function () { include("view/WorksRequests/Interfaz.php"); });
$router->get('/Curriculum', function () { include("view/Curriculum/Interfaz.php"); });
$router->get('/Search', function () { include("view/Search/Interfaz.php"); });
// Rutas para vistas - End
// Rutas de funciones - Start
$router->post('/SingIn', function () {
    $Function = new Access_Functions();

    $Function->SingInFn();
});

$router->post('/SingUp', function () {
    $Function = new Access_Functions();

    $Function->SingUpFn();
});

$router->post('/SetCVData', function () {
    $Function = new Controller_Functions();

    $Function->UploadCV("Update");
});

$router->post('/ResetPassword/{Action}', function ($Action) {
    $Function = new Access_Functions();

    $Function->ResetPasswordFn($Action);
});

$router->post('/Company', function () {
    $Function = new Client_Functions();

    $Function->RequestWork();
});

$router->post('/WorksRequests', function () {
    $Function = new Client_Functions();

    $Function->RecoverWorksRequests();
});

$router->post('/GetUserCV', function () {
    $Function = new Client_Functions();

    $Function->GetUserCV();
});

$router->post('/GetCVData', function () {
    $Function = new Client_Functions();

    $Function->GetCVDataFn();
});

$router->post('/SendComment', function () {
    $Function = new Client_Functions();

    $Function->SendCommentFn();
});

$router->post('/GetComments', function () {
    $Function = new Client_Functions();

    $Function->GetCommentsFn();
});

$router->post('/Search', function () {
    $Function = new Client_Functions();

    $Function->SearchFn();
});
// Rutas de funciones - End



$router->all('/SingOut', function () {
    $Function = new Controller_Functions();

    $Function->SingOut();
});

$router->set404(function() {
    header('location: ./');
});

// Terminacion de definicion de rutas


$router->run();
