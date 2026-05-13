<?php
// Reporte de errores para desarrollo
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Capturamos el módulo (PHP 5 Style)
$modulo = (isset($_GET['mod']) && $_GET['mod'] != '') ? $_GET['mod'] : 'inicio';

$modulo = (isset($_GET['mod']) && $_GET['mod'] != '') ? $_GET['mod'] : 'productos';

$modulo = (isset($_GET['mod']) && $_GET['mod'] != '') ? $_GET['mod'] : 'ventas';

$modulo = (isset($_GET['mod']) && $_GET['mod'] != '') ? $_GET['mod'] : 'estadisticas';

// Limpieza de seguridad básica para evitar saltos de directorio
$modulo = str_replace(array('.', '/', '\\'), '', $modulo);

// 1. Cargar el marco superior (Layout)
include 'layouts/header.php';
include 'layouts/sidebar.php';

// 2. Contenedor del contenido
echo '<main class="main-content">';
    
    $view_path = "modulos/" . $modulo . "/" . $modulo . "_view.php";

    if (file_exists($view_path)) {
        include $view_path;
    } else {
        echo "<div class='card'>
                <h1>Módulo no encontrado</h1>
                <p>No se pudo cargar: " . htmlspecialchars($view_path) . "</p>
              </div>";
    }

echo '</main>';

// 3. Cargar el cierre
include 'layouts/footer.php';