<?php
// SCRIPT CLIENTE FINAL Y CORREGIDO (visor.php)

$api_base_url = 'http://localhost/educarrecreacion6/api';
$api_user_email = 'tabares@gmail.com';
$api_user_password = '16748827';

// Obtiene el ID de la URL. Si no hay ID, será 0.
$IDOrden = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Variable que usará la tabla HTML. La inicializamos como un array vacío.
$orders = [];
$error_message = '';
$jwt_token = '';

// -------------------
// PASO 1: AUTENTICAR
// -------------------
try {
    $auth_url = $api_base_url . '/usuarios/?action=login';
    $auth_data = json_encode(['email' => $api_user_email, 'clave' => $api_user_password]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $auth_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $auth_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($http_code !== 200) throw new Exception("Error de autenticación. HTTP $http_code. " . $response);
    
    $auth_result = json_decode($response, true);
    if (!isset($auth_result['token'])) throw new Exception("No se recibió un token JWT.");
    
    $jwt_token = $auth_result['token'];

} catch (Exception $e) {
    $error_message = "Error en la autenticación: " . $e->getMessage();
}

// -------------------
// PASO 2: CONSULTAR DATOS (SI LA AUTENTICACIÓN FUE EXITOSA)
// -------------------
if (empty($error_message)) {
    try {
        $orders_url = $api_base_url . '/orders';
        if ($IDOrden > 0) {
            $orders_url .= '/' . $IDOrden;
        }

        curl_reset($ch);
        curl_setopt($ch, CURLOPT_URL, $orders_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $jwt_token]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($http_code !== 200) throw new Exception("Error al obtener la orden. HTTP $http_code. " . $response);
        
        $result = json_decode($response, true);

        // -- ESTA ES LA LÓGICA CLAVE Y CORREGIDA --
        // Si el resultado es un único objeto (una sola orden), lo metemos dentro de un array
        // para que el `foreach` de la tabla siempre funcione.
        if (isset($result['IDOrden'])) {
            $orders = [$result]; // Convierte el objeto único en un array con un elemento
        } else {
            $orders = $result; // Si ya es una lista, la usamos directamente
        }

    } catch (Exception $e) {
        $error_message = "Error al obtener datos: " . $e->getMessage();
    }
}

if (isset($ch)) {
    curl_close($ch);
}
?>
<div class="card">
    <div class="card-body">            
        <?php if (!empty($error_message)): ?>
            <div class="error">
                <strong>Error:</strong>
                <p><?php echo htmlspecialchars($error_message); ?></p>
            </div>
        <?php elseif (empty($orders)): ?>
            <div class="no-tickets">
                <p>No se encontraron ordenes o la respuesta de la API no fue válida.</p>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="card">              
                    <h5 class="card-header">No. <?php echo htmlspecialchars($order['IDOrden'] ?? ''); ?> <span class="<?php echo getEstadoClass($order['IDEstado']); ?>"><?php echo htmlspecialchars($order['estado']); ?></span></h5>
                    <div class="card-body">
                        <h5 class="card-title">Tipo: <?php echo getTipoProgramacion($order['IDTipoProgramacion']); echo $order['orden']; ?></h5>
                        <div class="row">
                            <div class="col">
                                <b>Cliente</b> <?php echo htmlspecialchars($order['cliente'] ?? ''); ?>
                            </div>
                            <div class="col">
                                <b>NIT</b> <?php echo htmlspecialchars($order['NIT'] ?? ''); ?>
                            </div>
                            <div class="col">
                                <b>Dirección</b> <?php echo htmlspecialchars($order['direccion'] ?? ''); ?>
                            </div>
                            <div class="col">
                                <b>Solicitante</b> <?php echo htmlspecialchars($order['solicitante'] ?? ''); ?>
                            </div>
                            <div class="col">
                                <b>OC</b> <?php echo htmlspecialchars($order['OC'] ?? ''); ?>
                            </div>
                            <div class="col">    
                                <b>Factura</b> <?php echo htmlspecialchars($order['factura'] ?? ''); ?>
                            </div>
                            <div class="col">
                                <b>Empresa</b> <?php echo htmlspecialchars($order['empresa'] ?? ''); ?>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col">
                            <b>Fecha Inicio</b> <?php echo htmlspecialchars($order['fecha'] ?? ''); ?>
                        </div>
                        <div class="col">
                            <b>Fecha Fin</b> <?php echo htmlspecialchars($order['fechaFinal'] ?? ''); ?>
                        </div>
                        <div class="col">
                            <b>Hora Inicio</b> <?php echo htmlspecialchars($order['horaInicio'] ?? ''); ?>
                        </div>
                        <div class="col">
                            <b>Hora Fin</b> <?php echo htmlspecialchars($order['horaFin'] ?? ''); ?>
                        </div>
                        <div class="col">
                            <b>Lugar</b> <?php echo htmlspecialchars($order['lugar'] ?? ''); ?>
                        </div>
                        <div class="col">
                            <b>Ciudad</b> <?php echo htmlspecialchars($order['ciudad'] ?? ''); ?>
                        </div>
                    </div>
                    <p class="card-text"><b>Observaciones:</b> <?php echo htmlspecialchars($order['observaciones'] ?? ''); ?></p>
                    <p class="card-text"><b>Descripción:</b> <?php echo htmlspecialchars($order['descripcion'] ?? ''); ?></p>
                    <p class="text-end"><small><i>Fecha Registro: <?php echo htmlspecialchars($order['fechaRegistro'] ?? ''); ?></i> </small></p>
                    <a href="#" class="btn btn-primary">Editar</a>
                </div>
                <?php /* ?>
                    <!-- DETALLE DE LA ORDEN -->
                    <?php foreach ($order['detalles'] as $detalle): ?>
                        <div class="card-body">  
                            <div class="row">
                                <div class="col">
                                    <b>CARGO</b> <?php echo $detalle['cargo']?><br>
                                    <b>CANTIDAD</b> <?php echo $detalle['cantidad']?>     
                                        <!-- DETALLE PROGRAMACION -->                               
                                        <?php foreach ($detalle['programacion'] as $programacion): ?>
                                            <div class="col">  
                                                USUARIO: <?php echo $programacion['usuario']?><br>
                                            </div>
                                        <?php endforeach; ?>    
                                </div>
                            </div>
                        </div>                        
                    <?php endforeach; ?>
                <?php */ ?>
                <hr>
                <!-- DETALLE DE LA ORDEN -->
                <?php foreach ($order['detalles'] as $detalle): ?>
                    <div class="card-body">
                        <div class="card">
                            <div class="card-header">
                                <h6>
                                    <?php echo $detalle['cargo']?> 
                                    <span class="badge text-bg-secondary"><?php echo $detalle['cantidad']?></span> 
                                    <span class="<?php echo getEstadoClass($detalle['IDEstado']) ?>"><?php echo $detalle['estado']?></span> 

                                </h6>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Solicitud: <?php echo $detalle['horaInicio']?> - <?php echo $detalle['horaFin']?></h5>
                                <p class="card-text">Tarifa: $<?php echo number_format($detalle['tarifa']);?> </p>
                                    <!-- DETALLE PROGRAMACION -->                               
                                    <?php foreach ($detalle['programacion'] as $programacion): ?>
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-body p-2">
                                                    <div class="row">                   
                                                        <div class="col">
                                                            <strong><?php echo $programacion['fechaProgramacion']?>:</strong> <?php echo $programacion['horaInicio']?> - <?php echo $programacion['horaFin']?>
                                                        </div>

                                                        <div class="col">
                                                           
                                                        </div>
                                                        <div class="col">
                                                            <div class="d-flex py-1 align-items-center">                                                                
                                                                <div class="flex-fill"> 
                                                                    <div class="text-muted"><?php echo $programacion['IDOrdenProgramacion']?></div>
                                                                    <img src="views/img/avatars/<?php echo $programacion['avatar']?>" alt="Imagen redondeada" class="avatar">
                                                                    <div class="font-weight-medium"><?php echo $programacion['usuario']?></div>
                                                                    <div class="text-muted"><a href="mailto:<?php echo $programacion['email']?>" class="text-reset"><?php echo $programacion['email']?></a></div>
                                                                    <div class="text-muted"><?php echo $programacion['cedula']?></div>
                                                                    <div class="text-muted"><?php echo $programacion['telefono']?></div>
                                                                    <div class="text-muted"><?php echo $programacion['cargo']?></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                 
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                            </div>
                        </div>
                    </div>           
                <?php endforeach; ?>







            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>



<?php

// 2. PROCESAR Y AGRUPAR LOS DATOS POR IDDetalleOrden
$groupedByDetail = [];

if (isset($orders[0]['detalles'])) {
    foreach ($orders[0]['detalles'] as $detail) {
        $detalleId = $detail['IDDetalleOrden'];
        
        // Solo procesar detalles que tengan programación
        if (isset($detail['programacion']) && !empty($detail['programacion'])) {
            
            $pivotedData = [];
            $uniqueDates = [];

            foreach ($detail['programacion'] as $schedule) {
                $colaboradorId = $schedule['IDColaborador'];
                $fecha = $schedule['fechaProgramacion'];
                $horaInicio = $schedule['horaInicio'];
                $horaFin = $schedule['horaFin'];

                $pivotedData[$colaboradorId][$fecha] = $horaInicio . '-' . $horaFin;
                if (!in_array($fecha, $uniqueDates)) {
                    $uniqueDates[] = $fecha;
                }
            }

            // Ordenar los datos para esta tabla específica
            sort($uniqueDates);
            ksort($pivotedData);

            // Guardar los datos procesados en el array agrupado
            $groupedByDetail[$detalleId] = [
                'cargo' => $detail['cargo'] ?? 'N/A', // Usar el cargo para el título
                'pivotedData' => $pivotedData,
                'uniqueDates' => $uniqueDates
            ];
        }
    }
}

// 3. ORDENAR LOS DATOS PARA LA VISUALIZACIÓN
// Ordenar las fechas cronológicamente para las columnas de la tabla
sort($uniqueDates);

// Ordenar la tabla por ID de Colaborador (clave del array)
ksort($pivotedData);


?>

<div class="container-fluid my-4">
    <h1 class="mb-5">Programación por Detalle de Orden</h1>

    <?php if (empty($groupedByDetail)): ?>
        <div class="alert alert-warning" role="alert">
            No se encontraron detalles con programación para mostrar.
        </div>
    <?php else: ?>
        <?php foreach ($groupedByDetail as $detalleId => $data): ?>
            
            <?php
                // Extraer los datos para la tabla actual
                $cargo = $data['cargo'];
                $pivotedData = $data['pivotedData'];
                $uniqueDates = $data['uniqueDates'];
            ?>

            <h2 class="mt-5">
                Detalle ID: <span class="text-primary"><?php echo htmlspecialchars($detalleId); ?></span> | 
                Cargo: <span class="text-secondary"><?php echo htmlspecialchars($cargo); ?></span>
            </h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Colaborador</th>
                            <?php foreach ($uniqueDates as $date): ?>
                                <th><?php echo htmlspecialchars($date); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pivotedData as $colaboradorId => $schedules): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($colaboradorId); ?></td>
                                <?php foreach ($uniqueDates as $date): ?>
                                    <td>
                                        <?php echo isset($schedules[$date]) ? htmlspecialchars($schedules[$date]) : ''; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <hr class="my-5"> <?php endforeach; ?>
    <?php endif; ?>
</div>


<!-- 
DETALLE
[cantidad] => 4
[cargo] => Gerencia

[IDDetalleOrden] => 19
[IDOrden] => 20
[IDCargo] => 1
[horaInicio] => 03:52:57
[] => 03:20:51

[tarifa] => 33615
[IDEstado] => 4
[IDUsuario] => 1
[fechaRegistro] => 2018-04-03 18:38:31


PROGRAMACION
[IDOrdenProgramacion] => 318
[IDDetalleOrden] => 25
[IDColaborador] => 64
[IDCargo] => 5
[IDUsuario] => 1


[cargo] => Coordinador
[usuario] => Sandra paola Rodriguez palomino
[email] => sandrapaolapalomino@63gmail.com
[avatar] => 031m.jpg
[cedula] => 29684990
[telefono] => 29684990


[fechaProgramacion] => 2025-06-24
[horaInicio] => 14:42:45
[horaFin] => 01:37:43
[turnos] => 2.00
[viaticos] => 42628
[contingencia] => 0
[fechaRegistro] => 2025-07-13 13:59:01
            -->