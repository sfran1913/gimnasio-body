</aside>
<aside class="sidebar">
    <div class="sidebar-logo">
        <h2>GESTIÓN<span>pro</span></h2>
    </div>

    <nav class="sidebar-nav" >
        <?php
        // Detectamos el módulo actual para poner la clase 'active'
        $current = (isset($_GET['mod'])) ? $_GET['mod'] : 'dashboard';
        ?>
    
        <a href="index.php?mod=inicio" class="<?php echo ($current == 'inicio') ? 'active' : '' ; ?>">
            Inicio
        </a>

        <a href="index.php?mod=ventas" class="<?php echo ($current == 'ventas') ? 'active' : '' ; ?>">
            Ventas
        </a>
 
        <a href="index.php?mod=productos" class="<?php echo ($current == 'productos') ? 'active' : ''; ?>">
            Productos
        </a>
       
        <a href="index.php?mod=estadisticas" class="<?php echo ($current == 'estadisticas') ? 'active' : ''; ?>">
            Estadisticas
        </a>
    </nav>
</aside>