<?php
// formulario_orden.php

$orden = null;
$editMode = false;

// Si se proporciona un ID en la URL, entramos en "modo edición"
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $editMode = true;
    $idOrden = $_GET['id'];
    
    // NOTA: En una aplicación real, aquí harías una llamada (usando cURL) a tu propia API
    // para obtener los datos de la orden y rellenar el formulario.
    // Ejemplo: $orden = tu_funcion_get_api('http://localhost/educarrecreacion6/api/orders/' . $idOrden);
    
    // Para este ejemplo, simularemos que hemos obtenido los datos.
    // Descomenta la siguiente línea y llénala con datos de prueba si lo necesitas.
    /*
    $orden = [
        'IDOrden' => 12,
        'orden' => 'O-012',
        'IDCliente' => 49,
        'IDEmpresa' => 2,
        'IDSolicitante' => 47,
        'IDCiudad' => 13,
        'fecha' => '2025-07-16',
        'fechaFinal' => '2025-07-14',
        'IDTipoProgramacion' => 1,
        'horaInicio' => '13:58:00',
        'horaFin' => '14:30:00',
        'lugar' => 'Dirección de ejemplo',
        'descripcion' => 'Descripción de la orden.',
        'observaciones' => 'Sin observaciones.',
        'OC' => 'OC-1012',
        'factura' => 'F-012',
        'IDEstado' => 1
    ];
    */
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editMode ? 'Editar' : 'Crear' ?> Orden de Servicio</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #f4f7f6; margin: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #2980b9; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        label { margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input[type="text"], input[type="date"], input[type="time"], select, textarea {
            padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 1rem;
        }
        textarea { resize: vertical; min-height: 100px; }
        button { grid-column: 1 / -1; padding: 12px; background-color: #2980b9; color: white; border: none; border-radius: 4px; font-size: 1.1rem; cursor: pointer; }
        button:hover { background-color: #3498db; }
        .radio-group label { margin-right: 15px; font-weight: normal; }
        #responseMessage { margin-top: 20px; padding: 10px; border-radius: 4px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h1><?= $editMode ? 'Editar Orden' : 'Crear Nueva Orden' ?></h1>
    <form id="orderForm" class="form-grid">
        
        <?php if ($editMode): ?>
            <input type="hidden" id="IDOrden" name="IDOrden" value="<?= htmlspecialchars($idOrden) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="orden">Número de Orden</label>
            <input type="text" id="orden" name="orden" value="<?= htmlspecialchars($orden['orden'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="IDCliente">Cliente</label>
            <select id="IDCliente" name="IDCliente" required>
                <option value="">Seleccione un cliente...</option>
                <option value="49" <?= ($orden['IDCliente'] ?? 0) == 49 ? 'selected' : '' ?>>Cliente Ejemplo (ID 49)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="IDEmpresa">Empresa</label>
            <select id="IDEmpresa" name="IDEmpresa" required>
                <option value="">Seleccione una empresa...</option>
                <option value="2" <?= ($orden['IDEmpresa'] ?? 0) == 2 ? 'selected' : '' ?>>Empresa Ejemplo (ID 2)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="IDSolicitante">Solicitante</label>
            <select id="IDSolicitante" name="IDSolicitante" required>
                <option value="">Seleccione un solicitante...</option>
                <option value="47" <?= ($orden['IDSolicitante'] ?? 0) == 47 ? 'selected' : '' ?>>Solicitante Ejemplo (ID 47)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="IDCiudad">Ciudad</label>
            <select id="IDCiudad" name="IDCiudad" required>
                <option value="">Seleccione una ciudad...</option>
                <option value="13" <?= ($orden['IDCiudad'] ?? 0) == 13 ? 'selected' : '' ?>>Ciudad Ejemplo (ID 13)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="IDEstado">Estado</label>
            <select id="IDEstado" name="IDEstado" required>
                <option value="">Seleccione un estado...</option>
                <option value="1" <?= ($orden['IDEstado'] ?? 0) == 1 ? 'selected' : '' ?>>En Proceso (ID 1)</option>
            </select>
        </div>
        <div class="form-group full-width radio-group">
            <label>Tipo de Programación:</label>
            <input type="radio" id="tipo0" name="IDTipoProgramacion" value="0" <?= ($orden['IDTipoProgramacion'] ?? 0) == 0 ? 'checked' : '' ?>> <label for="tipo0">Una fecha</label>
            <input type="radio" id="tipo1" name="IDTipoProgramacion" value="1" <?= ($orden['IDTipoProgramacion'] ?? 0) == 1 ? 'checked' : '' ?>> <label for="tipo1">Entre dos fechas</label>
        </div>
        <div class="form-group">
            <label for="fecha">Fecha Inicio</label>
            <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($orden['fecha'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="fechaFinal">Fecha Final</label>
            <input type="date" id="fechaFinal" name="fechaFinal" value="<?= htmlspecialchars($orden['fechaFinal'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="horaInicio">Hora Inicio</label>
            <input type="time" id="horaInicio" name="horaInicio" value="<?= htmlspecialchars($orden['horaInicio'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="horaFin">Hora Fin</label>
            <input type="time" id="horaFin" name="horaFin" value="<?= htmlspecialchars($orden['horaFin'] ?? '') ?>" required>
        </div>
        <div class="form-group full-width">
            <label for="lugar">Lugar del Evento</label>
            <textarea id="lugar" name="lugar" required><?= htmlspecialchars($orden['lugar'] ?? '') ?></textarea>
        </div>
        <div class="form-group full-width">
            <label for="descripcion">Descripción del Servicio</label>
            <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($orden['descripcion'] ?? '') ?></textarea>
        </div>
        <div class="form-group full-width">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones"><?= htmlspecialchars($orden['observaciones'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="OC">Orden de Compra (OC)</label>
            <input type="text" id="OC" name="OC" value="<?= htmlspecialchars($orden['OC'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="factura">Factura</label>
            <input type="text" id="factura" name="factura" value="<?= htmlspecialchars($orden['factura'] ?? '') ?>">
        </div>
        
        <button type="submit">Guardar Cambios</button>
    </form>
    <div id="responseMessage"></div>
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

        // --- IMPORTANTE: Obtén tu token JWT real aquí ---
        // Por ejemplo, de localStorage o una cookie.
        const token = 'PON_TU_TOKEN_JWT_VALIDO_AQUI'; 

        if (!token || token === 'PON_TU_TOKEN_JWT_VALIDO_AQUI') {
            alert('Error: El token de autenticación no está configurado en el script.');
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
                // Si la respuesta no es 2xx, la consideramos un error
                return response.json().then(err => { throw new Error(err.message || 'Error en la respuesta del servidor') });
            }
            return response.json();
        })
        .then(result => {
            responseDiv.style.color = 'green';
            responseDiv.textContent = result.message;
            // Opcional: Redirigir después de 2 segundos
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

</body>
</html>
