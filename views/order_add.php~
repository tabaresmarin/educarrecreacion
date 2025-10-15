<?php
// formulario_orden.php

$orden = [];
$editMode = false;

// Si hay un ID en la URL, estamos en modo edición
if (isset($_GET['id'])) {
    $editMode = true;
    $idOrden = intval($_GET['id']);
}

$api_base_url = 'http://localhost/educar/api';
$api_user_email = 'tabares@gmail.com';
$api_user_password = '16748827';

$jwt_token = '';
$error_message = '';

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
// PASO 2: CONSULTAR DATOS SI ESTÁ EN MODO EDICIÓN
// -------------------
if ($editMode && empty($error_message)) {
    try {
        $orders_url = $api_base_url . '/orders/' . $idOrden;

        curl_reset($ch);
        curl_setopt($ch, CURLOPT_URL, $orders_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $jwt_token]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($http_code !== 200) throw new Exception("Error al obtener la orden. HTTP $http_code. " . $response);
        
        $result = json_decode($response, true);

        if (isset($result['IDOrden'])) {
            $orden = $result;
        } else {
            throw new Exception("No se encontró la orden.");
        }

    } catch (Exception $e) {
        $error_message = "Error al obtener datos: " . $e->getMessage();
    }

    curl_close($ch);
}
?>

<div class="container">
    <div class="card">
        <h5 class="card-header bg-dark text-white">
            <?php if ($editMode): ?>
                No. <?php echo htmlspecialchars($orden['IDOrden'] ?? ''); ?>
                <span class="<?php echo getEstadoClass($orden['IDEstado'] ?? 0); ?>">
                    <?php echo htmlspecialchars($orden['estado'] ?? ''); ?>
                </span>
            <?php else: ?>
                Nueva Orden
            <?php endif; ?>
        </h5>

        <div class="card-body">
            <h5 class="card-title"><?php echo $editMode ? 'Editar Orden' : 'Crear Nueva Orden' ?></h5>

            <form id="orderForm" class="row g-3">
                <?php if ($editMode): ?>
                    <input type="hidden" id="IDOrden" name="IDOrden" value="<?php echo htmlspecialchars($idOrden) ?>">
                <?php endif; ?>

                <div class="col-md-3">
                    <label for="orden" class="form-label">Número de Orden</label>
                    <input type="text" id="orden" name="orden" value="<?php echo htmlspecialchars($orden['orden'] ?? '') ?>" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label for="IDCliente" class="form-label">Cliente</label>
                    <select id="IDCliente" name="IDCliente" class="form-select" required>
                        <option value="">Seleccione un cliente...</option>
                        <option value="49" <?php echo ($orden['IDCliente'] ?? 0) == 49 ? 'selected' : '' ?>>Cliente Ejemplo (ID 49)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="IDEmpresa" class="form-label">Empresa</label>
                    <select id="IDEmpresa" name="IDEmpresa" class="form-select" required>
                        <option value="">Seleccione una empresa...</option>
                        <option value="2" <?php echo ($orden['IDEmpresa'] ?? 0) == 2 ? 'selected' : '' ?>>Empresa Ejemplo (ID 2)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="IDSolicitante" class="form-label">Solicitante</label>
                    <select id="IDSolicitante" name="IDSolicitante" class="form-select" required>
                        <option value="">Seleccione un solicitante...</option>
                        <option value="47" <?php echo ($orden['IDSolicitante'] ?? 0) == 47 ? 'selected' : '' ?>>Solicitante Ejemplo (ID 47)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="IDCiudad" class="form-label">Ciudad</label>
                    <select id="IDCiudad" name="IDCiudad" class="form-select" required>
                        <option value="">Seleccione una ciudad...</option>
                        <option value="13" <?php echo ($orden['IDCiudad'] ?? 0) == 13 ? 'selected' : '' ?>>Ciudad Ejemplo (ID 13)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="OC" class="form-label">Orden de Compra (OC)</label>
                    <input type="text" id="OC" name="OC" value="<?php echo htmlspecialchars($orden['OC'] ?? '') ?>" class="form-control" maxlength="15" required>
                </div>

                <div class="col-md-3">
                    <label for="factura" class="form-label">Factura</label>
                    <input type="text" id="factura" name="factura" value="<?php echo htmlspecialchars($orden['factura'] ?? '') ?>" class="form-control" maxlength="15" required>
                </div>

                <div class="col-md-3">
                    <label for="IDEstado" class="form-label">Estado</label>
                    <select id="IDEstado" name="IDEstado" class="form-select" required>
                        <option value="">Seleccione un estado...</option>
                        <option value="1" <?php echo ($orden['IDEstado'] ?? 0) == 1 ? 'selected' : '' ?>>En Proceso (ID 1)</option>
                    </select>
                </div>

                <div class="form-group full-width radio-group">
                    <label class="form-label">Tipo de Programación</label><br>
                    <input type="radio" id="tipo0" name="IDTipoProgramacion" value="0" <?php echo ($orden['IDTipoProgramacion'] ?? 0) == 0 ? 'checked' : '' ?>> <label for="tipo0">Una fecha</label>
                    <input type="radio" id="tipo1" name="IDTipoProgramacion" value="1" <?php echo ($orden['IDTipoProgramacion'] ?? 0) == 1 ? 'checked' : '' ?>> <label for="tipo1">Entre dos fechas</label>                            
                </div>

                <div class="col-md-2">
                    <label for="fecha" class="form-label">Fecha Inicio</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($orden['fecha'] ?? '') ?>" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label for="fechaFinal" class="form-label">Fecha Final</label>
                    <input type="date" id="fechaFinal" name="fechaFinal" value="<?php echo htmlspecialchars($orden['fechaFinal'] ?? '') ?>" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label for="horaInicio" class="form-label">Hora Inicial</label>
                    <input type="time" id="horaInicio" name="horaInicio" value="<?php echo htmlspecialchars($orden['horaInicio'] ?? '') ?>" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label for="horaFin" class="form-label">Hora Final</label>
                    <input type="time" id="horaFin" name="horaFin" value="<?php echo htmlspecialchars($orden['horaFin'] ?? '') ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="lugar">Lugar del Evento</label>
                    <textarea id="lugar" name="lugar" class="form-control" required><?php echo htmlspecialchars($orden['lugar'] ?? '') ?></textarea>
                </div>

                <div class="col-md-6">
                    <label for="descripcion">Descripción del Servicio</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" required><?php echo htmlspecialchars($orden['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="col-md-6">
                    <label for="observaciones">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" required><?php echo htmlspecialchars($orden['observaciones'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Grabar</button>
                </div>
            </form>

            <div id="responseMessage"></div>
        </div>
    </div>
</div>

<script>
    document.getElementById('orderForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const isEditMode = !!data.IDOrden;
        const url = isEditMode ? `http://localhost/educarrecreacion6/api/orders/${data.IDOrden}` : 'http://localhost/educarrecreacion6/api/orders';
        const method = isEditMode ? 'PUT' : 'POST';

        const token = localStorage.getItem('jwt_token');

        if (!token) {
            alert('No has iniciado sesión. Serás redirigido al login.');
            window.location.href = 'login.php';
            return;
        }

        const responseDiv = document.getElementById('responseMessage');
        responseDiv.textContent = 'Enviando...';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Error en la respuesta del servidor') });
            }
            return response.json();
        })
        .then(result => {
            responseDiv.style.color = 'green';
            responseDiv.textContent = result.message;
            setTimeout(() => {
                // window.location.href = 'lista_ordenes.php';
            }, 2000);
        })
        .catch(error => {
            console.error('Error:', error);
            responseDiv.style.color = 'red';
            responseDiv.textContent = 'Error: ' + error.message;
        });
    });
</script>
