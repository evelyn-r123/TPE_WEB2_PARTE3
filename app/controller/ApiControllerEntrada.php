<?php
require_once 'app/view/JSONView.php';
require_once 'app/model/ModelEntrada.php';
require_once 'app/model/ModelCliente.php';
require_once 'app/helpers/Helpers.php';


class ApiControllerEntrada {

    private $view;   
    private $data;
    private $model;
    private $modelcliente;
    private $authHelper;

    public function __construct() {      
        $this->model = new ModelEntrada();
        $this->modelcliente = new ModelCliente();

        $this->view = new JSONView();
        $this->authHelper = new Helpers(); 

        $this->data = file_get_contents("php://input");
    }

    function getData() {
        
    return json_decode($this->data);
    }
    
    
    public function showEntradas() { //debo poner el token      
        $user = $this->authHelper->currentUser(); 
        if($user){
            try {
                // Obtener todas las tareas del modelo
                
                $sort = $_GET['sort'] ?? null;
                $order = $_GET['order'] ?? 'ASC';

                $entradas = $this->model->getEntradas($sort, $order);
                
                if($entradas){
                    $response = [
                    "status" => 200,
                    "data" => $entradas
                    ];
                    // Si hay tareas, devolverlas con un código 200 (éxito)
                    $this->view->response($response, 200);
                }
                else
                    // Si no hay tareas, devolver un mensaje con un código 404 (no encontrado)
                        $this->view->response("No hay entradas en la base de datos", 404);
            } catch (Exception $e) {
                // En caso de error del servidor, devolver un mensaje con un código 500 (error del servidor)
                $this->view->response("Error de servidor", 500);
                die();
            }

        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
        
    }

    public function showEntrada($params = null) {   
        $user = $this->authHelper->currentUser(); 
        if($user){

            $id = $params[':ID'];
    
            try {
                // Obtiene una tarea del modelo
                $entrada = $this->model->getEntrada($id);
                // Si existe la tarea, la retorna con un código 200 (éxito)
                if($entrada){
                    $response = [
                    "status" => 200,
                    "message" => $entrada
                    ];
                    $this->view->response($response, 200);                
                }
                else{
                    $response = [
                        "status" => 404,
                        "message" => "No existe la entrada en la base de datos."
                    ];
                    $this->view->response($response, 404);
                }
            } catch (Exception $e) {
                // En caso de error del servidor, devolver un mensaje con un código 500 (error del servidor)
                $this->view->response("Error de servidor", 500);
                die();
            }
        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
    }   
    
        public function showEntradasByCliente($params = null) {  
            $user = $this->authHelper->currentUser(); 

            if($user){

                $id = $params[':ID'];
                try {
                    // Obtiene una tarea del modelo
                    $entrada = $this->model->getEntradasByCliente($id);
                    // Si existe la tarea, la retorna con un código 200 (éxito)
                    if($entrada){
                        $response = [
                        "status" => 200,
                        "message" => $entrada
                        ];
                        $this->view->response($response, 200);                
                    }
                    else{
                        $response = [
                            "status" => 404,
                            "message" => "No existe la entrada del cliente en la base de datos."
                        ];
                        $this->view->response($response, 404);
                    }
                } catch (Exception $e) {
                    // En caso de error del servidor, devolver un mensaje con un código 500 (error del servidor)
                    $this->view->response("Error de servidor", 500);
                    die();
                }
            } 
            else{
                $this->view->response("Sin autorizacion", 401);
                die();
            }     
        }

    
    public function addEntrada() {
        $user = $this->authHelper->currentUser(); 

        if($user){
            $entradaNueva = $this->getData();
            if (!isset($entradaNueva->valor_final) ||
            empty($entradaNueva->tipo_entrada) ||
            !isset($entradaNueva->descuento_aplicado) ||
            empty($entradaNueva->id_cliente)) {

            $this->view->response("Faltan datos obligatorios", 400);
            return;
        }
            $cliente = $this->modelcliente->getCliente($entradaNueva->id_cliente); 

            if($cliente){
                $lastId = $this->model->insertEntrada(
                $entradaNueva->valor_final, 
                $entradaNueva->tipo_entrada, 
                $entradaNueva->descuento_aplicado,
                $entradaNueva->id_cliente);
                
            
                if($lastId){
                    $this->view->response("Se insertó correctamente con id: $lastId", 201);
                }else{
                    $this->view->response("No se pudo insertar correctamente la entrada", 404);
                    die();
                }
            }else{
                $this->view->response("no existe el cliente en la base de datos", 404);
                die();
            }
        
        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
    }

    public function deleteEntrada($params = null) {
        $user = $this->authHelper->currentUser(); 
        if($user){
            $id = $params[':ID'];
            $entrada = $this->model->getEntrada($id);
            if ($entrada) {
                $this->model->deleteEntrada($id);
                $this->view->response("Entrada $id, eliminada", 200);
            } else {
                $this->view->response("Entrada $id, no encontrada", 404);
                die();
            }
            }
        else {
            $this->view->response("Sin autorizacion", 401);
            die();
        }     
    }

    public function editarEntrada($params=null) {
        $user = $this->authHelper->currentUser(); 

        if($user){
            $id = $params[':ID'];
            $entradaNueva = $this->getData();
            if (!isset($entradaNueva->valor_final) ||
                empty($entradaNueva->tipo_entrada) ||
                !isset($entradaNueva->descuento_aplicado) ||
                empty($entradaNueva->id_cliente)) {

                $this->view->response("Faltan datos obligatorios", 400);
                return;
            }
            $entrada = $this->model->getEntrada($id);

            if (!$entrada) {
                $this->view->response("Entrada $id, no encontrada", 404);
                return;
            }
            $cliente = $this->modelcliente->getCliente($entradaNueva->id_cliente); 
            if($cliente){
                $lastId = $this->model->updateEntrada(
                    $id,
                    $entradaNueva->valor_final, 
                    $entradaNueva->tipo_entrada, 
                    $entradaNueva->descuento_aplicado,
                    $entradaNueva->id_cliente);
            if($lastId){
                $this->view->response("Se editó correctamente la entrada con id: $id", 200);
            }else{
                $this->view->response("No se pudo editar la entrada", 500);
                die();
            }
            }else{
                $this->view->response("no existe el cliente en la base de datos", 404);
                die();
            }
        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
    }
    
}