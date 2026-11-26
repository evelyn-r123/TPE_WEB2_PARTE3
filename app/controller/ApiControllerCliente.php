<?php
require_once 'app/view/JSONView.php';
require_once 'app/model/ModelCliente.php';
require_once 'app/helpers/Helpers.php';


class ApiControllerCliente {

    private $view;   
    private $data;
    private $model;
    private $authHelper;


    public function __construct() {      
        $this->model = new ModelCliente();
        $this->view = new JSONView();
        $this->authHelper = new Helpers(); 
        $this->data = file_get_contents("php://input");
    }

    function getData() {
        return json_decode($this->data);
    }
    
    
    public function showClientes() { //debo poner el token  
        $user = $this->authHelper->currentUser(); 
        if($user){
            try {
                // Obtener todas las tareas del modelo
                $clientes = $this->model->getClientes();
                if($clientes){
                    $response = [
                        "status" => 200,
                        "data" => $clientes
                        ];
                        // Si hay tareas, devolverlas con un código 200 (éxito)
                        $this->view->response($response, 200);
                        }
                        else
                            // Si no hay tareas, devolver un mensaje con un código 404 (no encontrado)
                        $this->view->response("No hay clientes en la base de datos", 404);
                        die();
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

    public function showCliente($params = null) {        
            $id = $params[':ID'];
            try {
                // Obtiene una tarea del modelo
                $cliente = $this->model->getCliente($id);
                // Si existe la tarea, la retorna con un código 200 (éxito)
                if($cliente){
                    $response = [
                    "status" => 200,
                    "message" => $cliente
                    ];
                    $this->view->response($response, 200);                
                }
                else{
                    $response = [
                        "status" => 404,
                        "message" => "No existe el cliente en la base de datos."
                    ];
                    $this->view->response($response, 404);
                    die();
                }
            } catch (Exception $e) {
                // En caso de error del servidor, devolver un mensaje con un código 500 (error del servidor)
                $this->view->response("Error de servidor", 500);
                die();
            }
        }
    
    public function addCliente() {
        
        $user = $this->authHelper->currentUser(); 

        if($user){
            $clienteNuevo = $this->getData();
            if (!isset($clienteNuevo->socio) ||
                empty($clienteNuevo->nombre) ||
                empty($clienteNuevo->fecha_nacimiento)) {

                $this->view->response("Faltan datos obligatorios", 400);
                return;
            }
                $lastId = $this->model->insertCliente(
                $clienteNuevo->socio,
                $clienteNuevo->nombre, 
                $clienteNuevo->fecha_nacimiento);

                
                if($lastId){
                    $this->view->response("Se insertó correctamente con id: $lastId", 201);
                }else{
                    $this->view->response("No se pudo insertar correctamente el cliente", 404);
                    die();
                }
        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
    }

    public function deleteCliente($params = null) {
        $user = $this->authHelper->currentUser();

        if (!$user) {
            $this->view->response("Sin autorizacion", 401);
            return;
        }
        $id = $params[':ID'];
        $cliente = $this->model->getCliente($id);
        if ($cliente) {
            $cliente = $this->model->deleteCliente($id);
            $this->view->response("cliente $id, eliminado", 200);
        } else {
            $this->view->response("cliente $id, no encontrado", 404);
            die();
        }
    }

    public function editarCliente($params=null) {
        $user = $this->authHelper->currentUser(); 

        if($user){
            $clienteNuevo = $this->getData();
            if (!isset($clienteNuevo->socio) ||
                empty($clienteNuevo->nombre) ||
                empty($clienteNuevo->fecha_nacimiento)) {

                $this->view->response("Faltan datos obligatorios", 400);
                return;
            }
            
            
            $id = $params[':ID'];

            $cliente = $this->model->getCliente($id);
            if ($cliente) {       
                $lastId = $this->model->updateCliente(
                    $id,
                    $clienteNuevo->socio, 
                    $clienteNuevo->nombre, 
                    $clienteNuevo->fecha_nacimiento,
                    );
                if($lastId){
                    $this->view->response("Se editó correctamente el cliente con id: $lastId", 200);
                }else{
                    $this->view->response("No se pudo editar el cliente", 500);
                    die();
                }
            } else {
                $this->view->response("cliente $id, no encontrado", 404);
                die();
            }                
        }
        else{
            $this->view->response("Sin autorizacion", 401);
            die();
        }
    }
    
}