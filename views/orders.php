<?php
// -------------------
// CONFIGURACIÓN DE LA API
// -------------------
// CAMBIA ESTOS VALORES PARA APUNTAR A TU API Y USAR TUS CREDENCIALES
$api_base_url = 'http://localhost/educar/api';
$api_user_email = 'tabares@gmail.com';      // Email para el login
$api_user_password = '16748827';                          // Clave para el login

$orders = [];
$error_message = '';
$jwt_token = '';

// -------------------
// PASO 1: AUTENTICAR Y OBTENER TOKEN JWT
// -------------------
try {
    $auth_url = $api_base_url . '/usuarios/?action=login';
    $auth_data = json_encode([
        'email' => $api_user_email,
        'clave' => $api_user_password
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $auth_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $auth_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($auth_data)
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($http_code !== 200) {
        throw new Exception("Error de autenticación. Respuesta del servidor: $http_code. " . $response);
    }

    $auth_result = json_decode($response, true);
    if (isset($auth_result['token'])) {
        $jwt_token = $auth_result['token'];
    } else {
        throw new Exception("No se recibió un token JWT en la respuesta de autenticación.");
    }

} catch (Exception $e) {
    $error_message = "Error en la autenticación: " . $e->getMessage();
}


// -------------------
// PASO 2: USAR EL TOKEN PARA OBTENER LOS TICKETS
// -------------------
if (empty($error_message) && !empty($jwt_token)) {
    try {
        $orders_url = $api_base_url . '/orders';

        // Reutilizamos el handle de cURL
        curl_reset($ch); // Limpiar opciones previas
        curl_setopt($ch, CURLOPT_URL, $orders_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // ¡Este es el paso clave! Enviamos el token en el header de autorización
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $jwt_token
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($http_code !== 200) {
            throw new Exception("Error al obtener los tickets. Respuesta del servidor: $http_code. " . $response);
        }

        $orders = json_decode($response, true);
        // Si la API devuelve un error en JSON (ej: { "message": "..."}), lo capturamos
        if (isset($orders['message'])) {
             throw new Exception("La API devolvió un mensaje: " . $orders['message']);
        }

    } catch (Exception $e) {
        $error_message = "Error al obtener datos: " . $e->getMessage();
    }
}

// Cerrar la sesión de cURL
if (isset($ch)) {
    curl_close($ch);
}

?>
    <?php if (!empty($error_message)): ?>
        <div class="error">
            <strong>Error:</strong>
            <p><?php echo htmlspecialchars($error_message); ?></p>
        </div>
    <?php else: ?>
        


<div class="card">
  <div class="card-body">
    <a href="index.php?opcion=order_add" class="btn btn-azure">Nueva Orden</a>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>IDOrden</th>
                    <th>cliente</th>
                    <th>fecha requerida</th>
                    <th>fechaFinal</th>
                    <th>horaInicio</th>
                    <th>horaFin</th>
                    <th>lugar</th>
                    <th>empresa</th>
                    <th>descripcion</th>
                    <th>observaciones</th>
                    <th>OC</th>
                    <th>solicitante</th>
                    <th>estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders) && is_array($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>                            
                            <td><a href="index.php?opcion=order&id=<?php echo $order['IDOrden'];?>" class="btn btn-secondary btn-sm"><?php echo getTipoProgramacion($order['IDTipoProgramacion']); echo $order['IDOrden']; ?></a></td>
                            <td><?php echo htmlspecialchars($order['cliente']); ?><br><small><?php echo htmlspecialchars($order['NIT']); ?></small></td>
                            <td><?php echo htmlspecialchars($order['fecha']); ?></td>
                            <td><?php echo htmlspecialchars($order['fechaFinal']); ?></td>
                            <td><?php echo htmlspecialchars($order['horaInicio']); ?></td>
                            <td><?php echo htmlspecialchars($order['horaFin']); ?></td>
                            <td><?php echo htmlspecialchars($order['lugar']); ?></td>
                            <td><?php echo htmlspecialchars($order['empresa']); ?></td>
                            <td><?php echo htmlspecialchars($order['descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($order['observaciones']); ?></td>
                            <td><?php echo htmlspecialchars($order['OC']); ?></td>
                            <td><?php echo htmlspecialchars(string: $order['solicitante']); ?></td>
                            <td><span class="<?php echo getEstadoClass($order['IDEstado']); ?>"><?php echo htmlspecialchars($order['estado']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-tickets">No se encontraron tickets o la respuesta de la API no fue válida.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
  </div>
</div>


    <?php endif; ?>