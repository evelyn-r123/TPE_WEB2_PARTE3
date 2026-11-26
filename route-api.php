<?php
    require_once('libs/Router.php');   
    require_once('app/controller/ApiControllerEntrada.php'); 
    require_once('app/controller/ApiControllerCliente.php');
    require_once('app/controller/AuthController.php');

    

    $router = new Router();

    // GET http://localhost/api/noticias 
    $router->addRoute('entradas', 'GET', 'ApiControllerEntrada', 'showEntradas');
    $router->addRoute('entradas/:ID', 'GET', 'ApiControllerEntrada', 'showEntrada');
    $router->addRoute('entradaCliente/:ID', 'GET', 'ApiControllerEntrada', 'showEntradasByCliente');
    $router->addRoute('entradasEliminar/:ID', 'DELETE', 'ApiControllerEntrada', 'deleteEntrada');
    $router->addRoute('entradasEditar/:ID', 'PUT', 'ApiControllerEntrada', 'editarEntrada');
    $router->addRoute('entradaAgregar', 'POST', 'ApiControllerEntrada', 'addEntrada');
    

    $router->addRoute('clientes', 'GET', 'ApiControllerCliente', 'showClientes');
    $router->addRoute('clientes/:ID', 'GET', 'ApiControllerCliente', 'showCliente');
    $router->addRoute('clientesEliminar/:ID', 'DELETE', 'ApiControllerCliente', 'deleteCliente');
    $router->addRoute('clientesEditar/:ID', 'PUT', 'ApiControllerCliente', 'editarCliente');
    $router->addRoute('clienteAgregar', 'POST', 'ApiControllerCliente', 'addCliente');

    $router->addRoute('login', 'POST', 'AuthController', 'login');





    $router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);