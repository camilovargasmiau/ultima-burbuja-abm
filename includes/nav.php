<?php
/** includes/nav.php — barra de navegación. Marca como activo el link de la página actual. */
$actual = basename($_SERVER['SCRIPT_NAME']);
?>
<header class="barra">
  <div class="barra-interna">
    <a class="marca" href="index.php">Última Burbuja <span>Ranking</span></a>
    <nav>
      <a href="index.php" class="<?= $actual === 'index.php' ? 'activo' : '' ?>">Ranking</a>
      <a href="alta.php"  class="<?= $actual === 'alta.php'  ? 'activo' : '' ?>">Nuevo Puntaje</a>
    </nav>
  </div>
</header>
