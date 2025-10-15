<?php #ini_set('display_errors', 1);ini_set('display_startup_errors', 1);error_reporting(E_ALL); ?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Control</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Google Fonts: ICONS -->

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="views/css/main.css">
    	<!-- favicon -->
	<link rel="apple-touch-icon" sizes="57x57" href="views/img/favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="views/img/favicon/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="views/img/favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="views/img/favicon/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="views/img/favicon/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="views/img/favicon/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="/img/faviconapple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="views/img/favicon/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="views/img/favicon/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="views/img/favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="views/img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="views/img/favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="views/img/favicon/favicon-16x16.png">
	<link rel="manifest" href="views/img/favicon/manifest.json">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="msapplication-TileImage" content="img/favicon/ms-icon-144x144.png">
	<meta name="theme-color" content="#ffffff">
  </head>
  <body>
  <?php include("views/funciones.php");?>

  <?php 
        if (isset($_GET['opcion'])) {
            switch ($_GET['opcion']) {
              case 'orders': $archivo="views/orders.php" ; $titulo="Listado de Ordenes"; break;   
              case 'order': $archivo="views/order.php" ; $titulo="Detalle de la Orden"; break;    
              case 'order_add': $archivo="views/order_add.php" ; $titulo="Detalle de la Orden"; break;             
              default: $archivo="views/contenido.php"; $titulo="Panel de Control"; break;
            }
        } else {
            $archivo="views/contenido.php"; $titulo="Panel de Control";
        }
    ?>

    <!-- NAVBAR HORIZONTAL -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom fixed-top shadow-sm">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">          
            <img src="views/img/logo-2.png" width="110" height="32" alt="Educar Recreación" class="navbar-brand-image">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuSuperior">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuSuperior">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="index.php">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php?opcion=orders">Ordenes</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Configuración</a></li>
            <li class="nav-item"><a class="nav-link" href="#" id="logoutButton">Salir</a></li>
          </ul>
          <span class="navbar-text text-white">
            <a href="logout.php" class="btn btn-sm btn-outline-light">Salir</a>
          </span>
        </div>
      </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container-fluid mt-4">
      <h1 class="h2"><b><?php echo $titulo;?></b></h1>
        <?php include($archivo);?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Inicializar todos los Popovers en la página
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
</script>

<script>
    // --- LÓGICA PARA CERRAR SESIÓN ---

    // 1. Esperamos a que el contenido de la página esté cargado
    document.addEventListener('DOMContentLoaded', function() {
        
        // 2. Buscamos el botón de logout por su ID
        const logoutBtn = document.getElementById('logoutButton');
        
        // 3. Si el botón existe, le asignamos un evento de clic
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function() {
                // 4. Mostramos una confirmación al usuario
                if (confirm('¿Estás seguro de que quieres cerrar la sesión?')) {
                    
                    // 5. ¡ACCIÓN CLAVE! Eliminamos el token del almacenamiento local
                    localStorage.removeItem('jwt_token');
                    
                    // 6. Redirigimos al usuario a la página de login
                    window.location.href = 'login.php';
                }
            });
        }
    });
</script>


    
  </body>
</html>


