<?php
/** includes/header.php — abre el HTML, carga estilos y muestra el menú. Requiere $titulo. */
$titulo = $titulo ?? 'Ranking';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> · Última Burbuja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main class="contenedor">
<?php if ($flash = get_flash()): ?>
  <div class="aviso aviso-<?= e($flash['tipo']) ?>" role="status"><?= e($flash['msg']) ?></div>
<?php endif; ?>
