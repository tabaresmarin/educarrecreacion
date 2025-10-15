<?php
// SCRIPT CLIENTE FINAL Y CORREGIDO (visor.php)

$api_base_url = 'http://localhost/educar/api';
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
                    <h5 class="card-header bg-dark text-white">No. <?php echo htmlspecialchars($order['IDOrden'] ?? ''); ?> <span class="<?php echo getEstadoClass($order['IDEstado']); ?>"><?php echo htmlspecialchars($order['estado']); ?></span></h5>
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
                    <a href="index.php?opcion=order_add&id=<?php echo $order['IDOrden']; ?>" class="btn btn-primary">Editar</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php

$groupedByDetail = [];

if (isset($orders[0]['detalles'])) {
    foreach ($orders[0]['detalles'] as $detail) {
        $detalleId = $detail['IDDetalleOrden'];
        
        if (isset($detail['programacion']) && !empty($detail['programacion'])) {
            
            $programacionData = [];
            $uniqueDates = [];

            // Guardar toda la información del detalle, excluyendo la programación que se procesará aparte
            $detailInfo = $detail;
            unset($detailInfo['programacion']);

            foreach ($detail['programacion'] as $schedule) {
                $colaboradorId = $schedule['IDColaborador'];
                $fecha = $schedule['fechaProgramacion'];

                // Guardar la información estática del colaborador si aún no lo hemos hecho
                if (!isset($programacionData[$colaboradorId])) {
                    $programacionData[$colaboradorId]['colaboradorInfo'] = [
                        'usuario' => $schedule['usuario'], 'email' => $schedule['email'], 'avatar' => $schedule['avatar'],
                        'cedula' => $schedule['cedula'], 'telefono' => $schedule['telefono']
                    ];
                    $programacionData[$colaboradorId]['schedules'] = [];
                }
                
                // Guardar todos los detalles de la programación para esa fecha
                $programacionData[$colaboradorId]['schedules'][$fecha] = $schedule;

                if (!in_array($fecha, $uniqueDates)) {
                    $uniqueDates[] = $fecha;
                }
            }

            sort($uniqueDates);
            ksort($programacionData);

            $groupedByDetail[$detalleId] = [
                'detailInfo' => $detailInfo,
                'programacionData' => $programacionData,
                'uniqueDates' => $uniqueDates
            ];
        }
    }
}
?>
<div class="container-fluid my-4">

    <?php if (empty($groupedByDetail)): ?>
        <div class="alert alert-warning" role="alert">No se encontraron detalles con programación para mostrar.</div>
    <?php else: ?>
        <?php foreach ($groupedByDetail as $detalleId => $data): ?>
            <?php
                $detailInfo = $data['detailInfo'];
                $programacionData = $data['programacionData'];
                $uniqueDates = $data['uniqueDates'];
            ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-cyan text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-card-list me-2"></i>Programación #<?php echo htmlspecialchars($detailInfo['IDDetalleOrden']); ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2"><strong>Cargo Solicitado:</strong> <?php echo htmlspecialchars($detailInfo['cargo']); ?></div>
                        <div class="col-md-2"><strong>Cantidad:</strong> <?php echo htmlspecialchars($detailInfo['cantidad']); ?></div>
                        <div class="col-md-2"><strong>Estado:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($detailInfo['estado']); ?></span></div>
                        <div class="col-md-2"><strong>Horario Solicitado:</strong> <?php echo htmlspecialchars($detailInfo['horaInicio']) . ' - ' . htmlspecialchars($detailInfo['horaFin']); ?></div>
                        <div class="col-md-4"><strong>Tarifa:</strong> $<?php echo number_format($detailInfo['tarifa'], 0, ',', '.'); ?></div>
                    </div>
                    <!-- <hr>
                    <div class="row">
                        <div class="col-md-3"><strong>ID Orden General:</strong> <?php echo htmlspecialchars($detailInfo['IDOrden']); ?></div>
                    </div> -->
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-secondary">
                        <tr>
                            <th>Colaborador</th>
                            <?php foreach ($uniqueDates as $date): ?>
                                <th><?php echo htmlspecialchars($date); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programacionData as $colaboradorId => $colaboradorData): ?>
                            <tr>
                                <td class="text-start">
                                    <div class="d-flex align-items-center">
                                        <img src="views/img/avatars/<?php echo htmlspecialchars($colaboradorData['colaboradorInfo']['avatar'] ?: 'default.png'); ?>" class="avatar" alt="Avatar">
                                        <div>
                                            <strong><?php echo htmlspecialchars($colaboradorData['colaboradorInfo']['usuario']); ?></strong><br>
                                            <small class="text-muted">C.C: <?php echo htmlspecialchars($colaboradorData['colaboradorInfo']['cedula']); ?></small><br>
                                            <small>
                                                <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M22 4H2.01L2 20h20V4zm-2 14H4V8l8 5 8-5v10zm-8-7L4 6h16l-8 5z"/></svg>
                                                <?php echo htmlspecialchars($colaboradorData['colaboradorInfo']['email']); ?>
                                            </small><br>
                                            <small> 
                                                <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M21 15.46l-5.27-.61-2.52 2.52c-2.83-1.44-5.15-3.75-6.59-6.59l2.53-2.53L8.54 3H3.03C2.45 13.18 10.82 21.55 21 20.97v-5.51z"/></svg>
                                                <?php echo htmlspecialchars($colaboradorData['colaboradorInfo']['telefono']); ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                
                                <?php foreach ($uniqueDates as $date): ?>
                                    <td>
                                    <?php if (isset($colaboradorData['schedules'][$date])): 
                                        $scheduleDetails = $colaboradorData['schedules'][$date];
                                        // Preparar contenido para el Popover
                                        $popoverContent = "<ul>";
                                        $popoverContent .= "<li><strong>Cargo:</strong> " . htmlspecialchars($scheduleDetails['cargo']) . "</li>";
                                        $popoverContent .= "<li><strong>Turnos:</strong> " . htmlspecialchars($scheduleDetails['turnos']) . "</li>";
                                        $popoverContent .= "<li><strong>Viáticos:</strong> $" . number_format($scheduleDetails['viaticos']) . "</li>";
                                        $popoverContent .= "<li><strong>Contingencia:</strong> " . ($scheduleDetails['contingencia'] ? 'Sí' : 'No') . "</li>";
                                        $popoverContent .= "</ul>";
                                    ?>
                                        <span class="fw-bold" 
                                              data-bs-toggle="popover" 
                                              data-bs-trigger="hover" 
                                              data-bs-html="true"
                                              title="Detalles de Programación" 
                                              data-bs-content="<?php echo htmlspecialchars($popoverContent); ?>">
                                              <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="#000000"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M22 5.72l-4.6-3.86-1.29 1.53 4.6 3.86L22 5.72zM7.88 3.39L6.6 1.86 2 5.71l1.29 1.53 4.59-3.85zM12.5 8H11v6l4.75 2.85.75-1.23-4-2.37V8zM12 4c-4.97 0-9 4.03-9 9s4.02 9 9 9c4.97 0 9-4.03 9-9s-4.03-9-9-9zm0 16c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/></svg>
                                              <?php echo htmlspecialchars($scheduleDetails['horaInicio']) . ' - ' . htmlspecialchars($scheduleDetails['horaFin']); ?>
                                        </span>
                                    <?php else: echo ''; endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <hr class="my-5 border-2">
        <?php endforeach; ?>
    <?php endif; ?>
</div>
