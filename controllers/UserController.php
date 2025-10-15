<?php
// controllers/UserController.php

class UserController {
    private $db;
    private $requestMethod;
    private $userId;
    private $action;

    public function __construct($db, $requestMethod, $userId, $action) {
        $this->db = $db;
        $this->requestMethod = $requestMethod;
        $this->userId = $userId;
        $this->action = $action;
    }

    public function processRequest() {
        if ($this->action == 'login') {
            return $this->login();
        }

        // Proteger las demás rutas
        $jwt = new JwtHandler();
        if ($jwt->decode() === null) {
            return $this->unauthorizedResponse();
        }

        switch ($this->requestMethod) {
            case 'GET':
                if ($this->userId) {
                    $response = $this->getUser($this->userId);
                } else {
                    $response = $this->getAllUsers();
                }
                break;
            case 'POST':
                $response = $this->createUser();
                break;
            case 'PUT':
                $response = $this->updateUser($this->userId);
                break;
            case 'DELETE':
                $response = $this->deleteUser($this->userId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        if ($response['body']) {
            echo $response['body'];
        }
    }
    
    private function login() {
        $input = (array) json_decode(file_get_contents('php://input'), TRUE);
        if (!isset($input['email']) || !isset($input['clave'])) {
            return $this->unprocessableEntityResponse('Email y clave son requeridos');
        }

        // ADVERTENCIA: MD5 es inseguro. Usar password_hash() y password_verify() en un proyecto real.
        $hashed_clave = md5($input['clave']);
        
        $stmt = $this->db->prepare("SELECT IDUsuario, email FROM t_usuarios WHERE email = :email AND clave = :clave AND estado = 1");
        $stmt->execute(['email' => $input['email'], 'clave' => $hashed_clave]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['message' => 'Credenciales inválidas']);
            return;
        }

        $jwt = new JwtHandler();
        $token = $jwt->encode(['id' => $user['IDUsuario'], 'email' => $user['email']]);

        header('HTTP/1.1 200 OK');
        echo json_encode(['token' => $token]);
    }
    
    private function getAllUsers() {
        $query = "SELECT IDUsuario, email, usuario, avatar, IDArea, estado FROM t_usuarios";
        $stmt = $this->db->query($query);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode($result);
        return $response;
    }
    
    // Aquí irían las implementaciones para getUser, createUser, updateUser y deleteUser...
    // Ejemplo de createUser:
    private function createUser() {
         $input = (array) json_decode(file_get_contents('php://input'), TRUE);
         // ... validaciones ...
         $hashed_clave = md5($input['clave']);
         $query = "INSERT INTO t_usuarios (email, usuario, clave, IDArea, estado) VALUES (:email, :usuario, :clave, :idarea, 1)";
         $stmt = $this->db->prepare($query);
         $stmt->execute([
            'email' => $input['email'],
            'usuario' => $input['usuario'],
            'clave' => $hashed_clave,
            'idarea' => $input['IDArea']
         ]);
         
         $response['status_code_header'] = 'HTTP/1.1 201 Created';
         $response['body'] = json_encode(['message' => 'Usuario creado', 'id' => $this->db->lastInsertId()]);
         return $response;
    }

    private function unprocessableEntityResponse($message) {
        header('HTTP/1.1 422 Unprocessable Entity');
        echo json_encode(['message' => $message]);
        exit();
    }

    private function unauthorizedResponse() {
        header('HTTP/1.1 401 Unauthorized');
        echo json_encode(['message' => 'Token inválido o no proporcionado']);
        exit();
    }

    private function notFoundResponse() {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['message' => 'Ruta no encontrada']);
        exit();
    }
}