<?php
// controllers/OrderControllers.php

class OrderController {
    private $db;
    private $requestMethod;
    private $IDOrden;

    public function __construct($db, $requestMethod, $IDOrden) {
        $this->db = $db;
        $this->requestMethod = $requestMethod;
        $this->IDOrden = $IDOrden;
    }
    
    public function processRequest() {
        // Proteger TODAS las rutas de tickets
        $jwt = new JwtHandler();
        if ($jwt->decode() === null) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['message' => 'Token inválido o no proporcionado']);
            exit();
        }

        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->IDOrden ? $this->getOrder($this->IDOrden) : $this->getAllOrders();
                break;
            case 'POST': // Para crear una nueva orden
                $response = $this->createOrder();
                break;
    
            case 'PUT': // Para actualizar una orden existente
                $response = $this->updateOrder($this->IDOrden);
                break;
            // ... otros casos POST, PUT, DELETE
            default:
                $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
                $response['body'] = null;
                break;
        }
        header($response['status_code_header']);
        if ($response['body']) {
            echo $response['body'];
        }
    }

    private function getAllOrders() {

        $query = "SELECT   `t_ordenes`.`IDOrden`,
                    `t_ordenes`.`orden`,
                    `t_ordenes`.`IDCliente`,
                    `t_ordenes`.`IDEmpresa`,
                    `t_ordenes`.`IDSolicitante`,
                    `t_ordenes`.`IDCiudad`,
                    `t_ordenes`.`fecha`,
                    `t_ordenes`.`fechaFinal`,
                    `t_ordenes`.`IDTipoProgramacion`,
                    `t_ordenes`.`horaInicio`,
                    `t_ordenes`.`horaFin`,
                    `t_ordenes`.`lugar`,
                    `t_ordenes`.`descripcion`,
                    `t_ordenes`.`observaciones`,
                    `t_ordenes`.`OC`,
                    `t_ordenes`.`factura`,
                    `t_ordenes`.`IDEstado`,
                    `t_ordenes`.`IDUsuario`,
                    `t_ordenes`.`fechaRegistro`,
                    `t_clientes`.`NIT`,
                    `t_clientes`.`cliente`,
                    `t_clientes`.`direccion`,
                    `t_empresas`.`empresa`,
                    `t_ciudades`.`ciudad`,
                    `t_solicitantes`.`solicitante`,
                    `t_ordenes_estados`.`estado`,
                    `t_ordenes_estados`.`color`
            FROM     `t_ordenes` 
            INNER JOIN `t_clientes`  ON `t_ordenes`.`IDCliente` = `t_clientes`.`IDCliente` 
            INNER JOIN `t_empresas`  ON `t_ordenes`.`IDEmpresa` = `t_empresas`.`IDEmpresa` 
            INNER JOIN `t_ciudades`  ON `t_ordenes`.`IDCiudad` = `t_ciudades`.`IDCiudad` 
            INNER JOIN `t_ordenes_estados`  ON `t_ordenes`.`IDEstado` = `t_ordenes_estados`.`IDEstado` 
            INNER JOIN `t_solicitantes`  ON `t_ordenes`.`IDSolicitante` = `t_solicitantes`.`IDSolicitante` 
            ORDER BY `t_ordenes`.`fecha` DESC ";
        
        $stmt = $this->db->query($query);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode($result);
        return $response;
    }

    private function getOrder($IDOrden) {
        // 1. OBTENER LA ORDEN PRINCIPAL
        $query = "SELECT  `t_ordenes`.*, `t_clientes`.cliente, `t_empresas`.empresa, `t_ciudades`.ciudad, `t_solicitantes`.solicitante, `t_ordenes_estados`.estado, `t_ordenes_estados`.color FROM `t_ordenes` INNER JOIN `t_clientes` ON `t_ordenes`.`IDCliente` = `t_clientes`.`IDCliente` INNER JOIN `t_empresas` ON `t_ordenes`.`IDEmpresa` = `t_empresas`.`IDEmpresa` INNER JOIN `t_ciudades` ON `t_ordenes`.`IDCiudad` = `t_ciudades`.`IDCiudad` INNER JOIN `t_ordenes_estados` ON `t_ordenes`.`IDEstado` = `t_ordenes_estados`.`IDEstado` INNER JOIN `t_solicitantes` ON `t_ordenes`.`IDSolicitante` = `t_solicitantes`.`IDSolicitante` WHERE (`t_ordenes`.`IDOrden` = :IDOrden)";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['IDOrden' => $IDOrden]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        // 2. VERIFICAR SI LA ORDEN EXISTE
        if (!$result) {
            // Si no existe, preparamos la respuesta 404 y terminamos.
            $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
            $response['body'] = json_encode(['message' => 'Orden no encontrada']);
        } else {
            // Si la orden SÍ existe, procedemos a buscar sus detalles y programación.
    
            // 3. OBTENER LOS DETALLES DE LA ORDEN
            $queryDetalles = "SELECT d.*, c.cargo, e.estado FROM t_ordenes_detalle d 
            INNER JOIN t_cargos c ON d.IDCargo = c.IDCargo 
            INNER JOIN t_ordenes_estados e ON d.IDEstado = e.IDEstado 
            WHERE d.IDOrden = :IDOrden";
            $stmtDetalles = $this->db->prepare($queryDetalles);
            $stmtDetalles->execute(['IDOrden' => $IDOrden]);
            $detallesResult = $stmtDetalles->fetchAll(PDO::FETCH_ASSOC);
    
            // 4. ✨ NUEVO: OBTENER LA PROGRAMACIÓN PARA CADA DETALLE
            // Usamos un bucle y una referencia (&) para poder modificar cada detalle directamente.
            foreach ($detallesResult as &$detalle) {
                $queryProgramacion = "SELECT   `t_ordenes_programacion`.*,
                        `t_cargos`.`cargo`,
                        `t_usuarios`.`usuario`,
                        `t_ordenes_programacion`.`IDOrdenProgramacion`,
                        `t_usuarios`.`email`,
                        `t_usuarios`.`avatar`,
                        `t_colaboradores`.`cedula`,
                        `t_colaboradores`.`telefono`
                FROM     `t_ordenes_programacion` 
                INNER JOIN `t_cargos`  ON `t_ordenes_programacion`.`IDCargo` = `t_cargos`.`IDCargo` 
                INNER JOIN `t_colaboradores`  ON `t_ordenes_programacion`.`IDColaborador` = `t_colaboradores`.`IDColaborador` 
                INNER JOIN `t_usuarios`  ON `t_usuarios`.`IDUsuario` = `t_colaboradores`.`IDUsuario`   
                WHERE IDDetalleOrden = :IDDetalleOrden";
                $stmtProgramacion = $this->db->prepare($queryProgramacion);
                $stmtProgramacion->execute(['IDDetalleOrden' => $detalle['IDDetalleOrden']]);
                $programacionResult = $stmtProgramacion->fetchAll(PDO::FETCH_ASSOC);
    
                // Añadimos el resultado como un nuevo campo 'programacion' al detalle actual.
                $detalle['programacion'] = $programacionResult;
            }
            unset($detalle); // Romper la referencia del bucle
    
            // 5. AÑADIR LOS DETALLES (CON SU PROGRAMACIÓN) AL RESULTADO PRINCIPAL
            $result['detalles'] = $detallesResult;
            
            // 6. PREPARAR LA RESPUESTA FINAL
            $response['status_code_header'] = 'HTTP/1.1 200 OK';
            $response['body'] = json_encode($result);
        }
    
        return $response;
    }

    // En OrderController.php, después del método getOrder()

// En OrderController.php, después del método getOrder()

private function createOrder() {
    // Obtenemos los datos enviados en el cuerpo de la petición
    $input = (array) json_decode(file_get_contents('php://input'), TRUE);

    // Aquí iría la validación de datos (ej. asegurarse de que los campos no estén vacíos)
    // Por simplicidad, la omitimos, pero es MUY importante en producción.

    $query = "
        INSERT INTO t_ordenes (orden, IDCliente, IDEmpresa, IDSolicitante, IDCiudad, fecha, fechaFinal, IDTipoProgramacion, horaInicio, horaFin, lugar, descripcion, observaciones, OC, factura, IDEstado, IDUsuario, fechaRegistro)
        VALUES (:orden, :IDCliente, :IDEmpresa, :IDSolicitante, :IDCiudad, :fecha, :fechaFinal, :IDTipoProgramacion, :horaInicio, :horaFin, :lugar, :descripcion, :observaciones, :OC, :factura, :IDEstado, :IDUsuario, NOW());
    ";

    try {
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':orden' => $input['orden'],
            ':IDCliente' => $input['IDCliente'],
            ':IDEmpresa' => $input['IDEmpresa'],
            ':IDSolicitante' => $input['IDSolicitante'],
            ':IDCiudad' => $input['IDCiudad'],
            ':fecha' => $input['fecha'],
            ':fechaFinal' => $input['fechaFinal'] ?? null,
            ':IDTipoProgramacion' => $input['IDTipoProgramacion'],
            ':horaInicio' => $input['horaInicio'],
            ':horaFin' => $input['horaFin'],
            ':lugar' => $input['lugar'],
            ':descripcion' => $input['descripcion'],
            ':observaciones' => $input['observaciones'],
            ':OC' => $input['OC'],
            ':factura' => $input['factura'],
            ':IDEstado' => $input['IDEstado'],
            ':IDUsuario' => 1 // Deberías obtener esto del token JWT
        ]);

        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode(['message' => 'Orden creada con éxito', 'id' => $this->db->lastInsertId()]);
    } catch (\PDOException $e) {
        $response['status_code_header'] = 'HTTP/1.1 500 Internal Server Error';
        $response['body'] = json_encode(['message' => 'Error al crear la orden: ' . $e->getMessage()]);
    }

    return $response;
}

private function updateOrder($id) {
    if (!$id) {
        $response['status_code_header'] = 'HTTP/1.1 400 Bad Request';
        $response['body'] = json_encode(['message' => 'ID de orden no proporcionado para la actualización.']);
        return $response;
    }

    $input = (array) json_decode(file_get_contents('php://input'), TRUE);

    $query = "
        UPDATE t_ordenes
        SET
            orden = :orden,
            IDCliente = :IDCliente,
            IDEmpresa = :IDEmpresa,
            IDSolicitante = :IDSolicitante,
            IDCiudad = :IDCiudad,
            fecha = :fecha,
            fechaFinal = :fechaFinal,
            IDTipoProgramacion = :IDTipoProgramacion,
            horaInicio = :horaInicio,
            horaFin = :horaFin,
            lugar = :lugar,
            descripcion = :descripcion,
            observaciones = :observaciones,
            OC = :OC,
            factura = :factura,
            IDEstado = :IDEstado
        WHERE IDOrden = :IDOrden;
    ";

    try {
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':orden' => $input['orden'],
            ':IDCliente' => $input['IDCliente'],
            ':IDEmpresa' => $input['IDEmpresa'],
            ':IDSolicitante' => $input['IDSolicitante'],
            ':IDCiudad' => $input['IDCiudad'],
            ':fecha' => $input['fecha'],
            ':fechaFinal' => $input['fechaFinal'] ?? null,
            ':IDTipoProgramacion' => $input['IDTipoProgramacion'],
            ':horaInicio' => $input['horaInicio'],
            ':horaFin' => $input['horaFin'],
            ':lugar' => $input['lugar'],
            ':descripcion' => $input['descripcion'],
            ':observaciones' => $input['observaciones'],
            ':OC' => $input['OC'],
            ':factura' => $input['factura'],
            ':IDEstado' => $input['IDEstado'],
            ':IDOrden' => $id
        ]);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode(['message' => 'Orden actualizada con éxito']);
    } catch (\PDOException $e) {
        $response['status_code_header'] = 'HTTP/1.1 500 Internal Server Error';
        $response['body'] = json_encode(['message' => 'Error al actualizar la orden: ' . $e->getMessage()]);
    }

    return $response;
}


}
