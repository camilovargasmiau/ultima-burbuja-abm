<?php
/**
 * includes/form_puntaje.php — formulario compartido por alta.php y editar.php.
 * Variables esperadas: $valores, $errores, $jugadores, $accion, $textoBoton
 */
?>
<form method="post" action="<?= e($accion) ?>" class="formulario" novalidate>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

  <div class="campo">
    <label for="id_jugador">Jugador</label>
    <select id="id_jugador" name="id_jugador">
      <option value="">Elegí un jugador</option>
      <?php foreach ($jugadores as $j): ?>
        <option value="<?= (int)$j['id'] ?>" <?= (int)$valores['id_jugador'] === (int)$j['id'] ? 'selected' : '' ?>>
          <?= e($j['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="campo">
    <label for="nuevo_jugador">O Creá Uno Nuevo</label>
    <input type="text" id="nuevo_jugador" name="nuevo_jugador" maxlength="40"
           value="<?= e($valores['nuevo_jugador']) ?>" placeholder="Nombre del jugador">
    <small>Si completás este campo, se usa en lugar de la lista.</small>
  </div>
  <?php error_campo($errores, 'jugador'); ?>

  <div class="fila">
    <div class="campo">
      <label for="puntaje">Puntaje</label>
      <input type="number" id="puntaje" name="puntaje" min="0" value="<?= e($valores['puntaje']) ?>">
      <?php error_campo($errores, 'puntaje'); ?>
    </div>
    <div class="campo">
      <label for="burbujas">Burbujas Recolectadas</label>
      <input type="number" id="burbujas" name="burbujas" min="0" value="<?= e($valores['burbujas']) ?>">
      <?php error_campo($errores, 'burbujas'); ?>
    </div>
  </div>

  <div class="fila">
    <div class="campo">
      <label for="sala_alcanzada">Sala Alcanzada (1 a 6)</label>
      <input type="number" id="sala_alcanzada" name="sala_alcanzada" min="1" max="6" value="<?= e($valores['sala_alcanzada']) ?>">
      <?php error_campo($errores, 'sala_alcanzada'); ?>
    </div>
    <div class="campo">
      <label for="resultado">Resultado</label>
      <select id="resultado" name="resultado">
        <option value="victoria" <?= $valores['resultado'] === 'victoria' ? 'selected' : '' ?>>Victoria</option>
        <option value="derrota"  <?= $valores['resultado'] === 'derrota'  ? 'selected' : '' ?>>Derrota</option>
      </select>
      <?php error_campo($errores, 'resultado'); ?>
    </div>
  </div>

  <div class="campo">
    <label for="fecha">Fecha</label>
    <input type="date" id="fecha" name="fecha" value="<?= e($valores['fecha']) ?>">
    <?php error_campo($errores, 'fecha'); ?>
  </div>

  <div class="botones">
    <button type="submit" class="btn"><?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-sec">Cancelar</a>
  </div>
</form>
