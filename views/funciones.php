<?php 
// Función para dar color a la prioridad
function getPrioridadClass($prioridad) {
    switch (strtolower($prioridad)) {
        case 'alta': return 'prioridad-alta';
        case 'media': return 'prioridad-media';
        case 'baja': return 'prioridad-baja';
        default: return '';
    }
}
function getEstadoClass($estado) {
    switch ($estado) {
        case '1': return 'badge text-bg-warning';
        case '2': return 'badge text-bg-danger';
        case '3': return 'badge text-bg-success';
        case '4': return 'badge text-bg-info';
        case '5': return 'badge text-bg-light';
        case '6': return 'badge text-bg-primary';
        case '7': return 'badge text-bg-secondary';
        case '8': return 'badge text-bg-dark';
        default: return '';
    }
}

function getTipoProgramacion($id) {
    switch ($id) {
        case '0': return '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#03349a"><g><rect fill="none" height="24" width="24"/></g><g><path d="M12,2C6.48,2,2,6.48,2,12c0,5.52,4.48,10,10,10s10-4.48,10-10C22,6.48,17.52,2,12,2z M19.46,9.12l-2.78,1.15 c-0.51-1.36-1.58-2.44-2.95-2.94l1.15-2.78C16.98,5.35,18.65,7.02,19.46,9.12z M12,15c-1.66,0-3-1.34-3-3s1.34-3,3-3s3,1.34,3,3 S13.66,15,12,15z M9.13,4.54l1.17,2.78c-1.38,0.5-2.47,1.59-2.98,2.97L4.54,9.13C5.35,7.02,7.02,5.35,9.13,4.54z M4.54,14.87 l2.78-1.15c0.51,1.38,1.59,2.46,2.97,2.96l-1.17,2.78C7.02,18.65,5.35,16.98,4.54,14.87z M14.88,19.46l-1.15-2.78 c1.37-0.51,2.45-1.59,2.95-2.97l2.78,1.17C18.65,16.98,16.98,18.65,14.88,19.46z"/></g></svg>';
        case '1': return '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#fa6501"><g><rect fill="none" height="24" width="24" y="0"/></g><g><g><g><polygon points="2,22 16,17 7,8"/><path d="M14.53,12.53L21,6.05l1.48,1.48l1.06-1.06L21,3.93l-7.53,7.53L14.53,12.53z"/><path d="M10.94,6L9.47,7.47l1.06,1.06l2.54-2.54l-2.54-2.53L9.47,4.53L10.94,6z"/><path d="M18.97,9.97l-3.5,3.5l1.06,1.06L19,12.06l2.5,2.49l1.06-1.06L18.97,9.97z"/><path d="M15.97,4.97l-4.5,4.5l1.06,1.06L18.07,5l-3.53-3.53l-1.06,1.06L15.97,4.97z"/></g></g></g></svg>';
        default: return '';
    }
}


