<?php
session_start();

// Incluir el archivo de cookies
include('cookies.php');

// Renovar la cookie si existe
if (isset($_COOKIE["usuario_logueado"])) {
    setcookie("usuario_logueado", $_COOKIE["usuario_logueado"], time() + 10800, "/", "", true, true);
} else {
    // Si no existe la cookie, redirigir al login
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Académico</title>
    <link rel="icon" href="imagenes/UCI_LOGO.ico" type="LOGO-UNIVERSIDAD ">

    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="estilos/menu.css">
    
    <!-- Script integrado para animación y sesión -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // ============ ANIMACIÓN DEL BANNER ============
        const banner = document.querySelector(".banner-header");
        if (banner) {
            banner.style.opacity = "0";
            banner.style.transform = "translateY(-20px)";
            banner.style.transition = "none"; // Reset inicial

            setTimeout(() => {
                banner.style.transition = "opacity 0.8s ease-out, transform 0.8s ease-out";
                banner.style.opacity = "1";
                banner.style.transform = "translateY(0)";
            }, 300);
        }

        // ============ VERIFICACIÓN DE SESIÓN ============
        function getCookie(nombre) {
            const cookies = document.cookie.split(';');
            for (let i = 0; i < cookies.length; i++) {
                const cookie = cookies[i].trim();
                if (cookie.startsWith(nombre + '=')) {
                    return cookie.substring(nombre.length + 1);
                }
            }
            return null;
        }

        function verificarExpiracion() {
            const expira = getCookie("expira");
            if (!expira) return;

            const tiempoRestante = expira - Math.floor(Date.now() / 1000);
            const minutos = Math.floor(tiempoRestante / 60);

            // Mostrar advertencia cuando falten 5 minutos o menos
            if (tiempoRestante > 0 && tiempoRestante <= 300) {
                const modal = new bootstrap.Modal(document.getElementById('sessionModal'));
                
                // Actualizar el mensaje con el tiempo exacto
                document.getElementById('tiempo-restante').textContent = minutos;
                modal.show();
                
                // Actualizar cada minuto
                const intervalo = setInterval(() => {
                    const nuevosSegundos = expira - Math.floor(Date.now() / 1000);
                    const nuevosMinutos = Math.floor(nuevosSegundos / 60);
                    
                    if (nuevosSegundos <= 0) {
                        clearInterval(intervalo);
                        window.location.href = "logout.php";
                    } else {
                        document.getElementById('tiempo-restante').textContent = nuevosMinutos;
                    }
                }, 60000);
            }
        }

        // Verificar cada 30 segundos
        setInterval(verificarExpiracion, 30000);
        verificarExpiracion(); // Verificar al cargar
    });
    </script>
</head>
<body>
    <!-- Modal para advertencia de sesión -->
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">¡Sesión por expirar!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Tu sesión expirará en <span id="tiempo-restante">5</span> minutos.</p>
                    <div class="progress">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continuar</button>
                    <a href="logout.php" class="btn btn-primary">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner animado -->
    <header class="banner-header">
        <img src="imagenes/UCI_LOGO.png" alt="Logo" class="logo">
        <h1 class="titulo-header">SEMÁFORO ACADÉMICO</h1>
    </header>

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCentered" aria-controls="navbarCentered" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-center" id="navbarCentered">
                <ul class="navbar-nav">
                    <!-- Sistema -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownSistema" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Sistema
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownSistema">
                            <li><a class="dropdown-item" href="Usuarios.php">Usuarios</a></li> 
                            <li><a class="dropdown-item" href="perfiles.php">Perfiles</a></li>
                        </ul>
                    </li>

                    <!-- Administración Académica -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownAcademica" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Administración Académica
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownAcademica">
                            <li><a class="dropdown-item" href="direcciones.php">Direcciones</a></li>
                            <li><a class="dropdown-item" href="maestros.php">Maestros</a></li>
                            <li><a class="dropdown-item" href="Coordinaciones.php">Coordinaciones</a></li>
                            <li><a class="dropdown-item" href="asignar_alumnos.php">Alumnos</a></li>
                        </ul>
                    </li>

                    <!-- Materias y Horarios -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMateriasHorarios" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Materias y Horarios
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMateriasHorarios">
                            <li><a class="dropdown-item" href="grupos.php">Grupos</a></li>
                            <li><a class="dropdown-item" href="cuatrimestre.php">Cuatrimestres</a></li>
                            <li><a class="dropdown-item" href="Carreras.php">Carreras</a></li>
                            <li><a class="dropdown-item" href="materias.php">Materias</a></li>
                            <li><a class="dropdown-item" href="Menu_Horarios.php">Horarios</a></li>
                            <li><a class="dropdown-item" href="planesdeestudio.php">Planes de Estudio</a></li>
                        </ul>
                    </li>

                    <!-- Seguimiento -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownSeguimiento" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Seguimiento
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownSeguimiento">
                            <li><a class="dropdown-item" href="asistencia.php">Asistencia</a></li>
                            <li><a class="dropdown-item" href="actividades.php">Actividades</a></li>
                            <li><a class="dropdown-item" href="calificaciones.php">Calificaciones</a></li>
                            <li><a class="dropdown-item" href="parciales.php">Parciales</a></li>
                        </ul>
                    </li>

                    <!-- Tablero -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownTablero" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Tablero
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownTablero">
                            <li><a class="dropdown-item" href="tablero.html">Tablero</a></li>
                        </ul>
                    </li>

                    <!-- Capturas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCapturas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Capturas
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownCapturas">
                            <li><a class="dropdown-item" href="asistencias.php">Registro Manual Asistencia</a></li>
                        </ul>
                    </li>

                    <!-- Cerrar Sesión -->
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Cerrar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-5 p-4">
        <!-- Carrusel de imágenes -->
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 5"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="imagenes/1.jpg" class="d-block w-100" alt="Imagen 1">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/2.jpg" class="d-block w-100" alt="Imagen 2">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/3.jpg" class="d-block w-100" alt="Imagen 3">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/4.jpg" class="d-block w-100" alt="Imagen 4">
                </div>
                <div class="carousel-item">
                    <img src="imagenes/5.jpg" class="d-block w-100" alt="Imagen 5">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>