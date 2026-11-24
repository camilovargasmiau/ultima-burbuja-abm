<?php
/**
 * includes/funciones.php
 * Funciones compartidas por todas las páginas: escape de HTML, mensajes
 * flash, protección CSRF y validación del formulario de puntajes.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escapa texto antes de imprimirlo en HTML (previene XSS). */
function e($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

/* ---------- Mensajes flash (se muestran una sola vez tras redirigir) ---------- */
function set_flash(string $tipo, string $msg): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
}
function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- Token CSRF: evita que otro sitio envíe formularios por vos ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_check(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
        http_response_code(400);
        exit('Token de seguridad inválido. Volvé atrás y reintentá.');
    }
}

/* ---------- Datos y validación ---------- */
function jugadores_todos(PDO $pdo): array
{
    return $pdo->query('SELECT id, nombre FROM jugadores ORDER BY nombre')->fetchAll();
}

function entero($valor, int $min, int $max)
{
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
}

/** Imprime el mensaje de error de un campo, si existe. */
function error_campo(array $errores, string $campo): void
{
    if (isset($errores[$campo])) {
        echo '<p class="error">' . e($errores[$campo]) . '</p>';
    }
}

/**
 * Limpia y valida los datos del formulario.
 * Devuelve los valores ya saneados y completa $errores por referencia.
 */
function validar_puntaje(PDO $pdo, array $in, array &$errores): array
{
    $d = [
        'id_jugador'     => (int)($in['id_jugador'] ?? 0),
        'nuevo_jugador'  => trim($in['nuevo_jugador'] ?? ''),
        'puntaje'        => trim($in['puntaje'] ?? ''),
        'burbujas'       => trim($in['burbujas'] ?? ''),
        'sala_alcanzada' => trim($in['sala_alcanzada'] ?? ''),
        'resultado'      => $in['resultado'] ?? '',
        'fecha'          => trim($in['fecha'] ?? ''),
    ];

    if (entero($d['puntaje'], 0, 1000000) === false) {
        $errores['puntaje'] = 'El puntaje debe ser un número entero entre 0 y 1.000.000.';
    }
    if (entero($d['burbujas'], 0, 1000) === false) {
        $errores['burbujas'] = 'Las burbujas deben ser un número entero entre 0 y 1.000.';
    }
    if (entero($d['sala_alcanzada'], 1, 6) === false) {
        $errores['sala_alcanzada'] = 'La sala alcanzada debe estar entre 1 y 6.';
    }
    if (!in_array($d['resultado'], ['victoria', 'derrota'], true)) {
        $errores['resultado'] = 'Elegí un resultado válido.';
    }
    $f = DateTime::createFromFormat('Y-m-d', $d['fecha']);
    if (!$f || $f->format('Y-m-d') !== $d['fecha']) {
        $errores['fecha'] = 'Ingresá una fecha válida.';
    }

    if ($d['nuevo_jugador'] !== '') {
        if (mb_strlen($d['nuevo_jugador']) > 40) {
            $errores['jugador'] = 'El nombre del jugador no puede superar los 40 caracteres.';
        }
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM jugadores WHERE id = ?');
        $st->execute([$d['id_jugador']]);
        if (!$st->fetchColumn()) {
            $errores['jugador'] = 'Elegí un jugador de la lista o escribí uno nuevo.';
        }
    }
    return $d;
}

/** Devuelve el id del jugador; si es nuevo (y no existe), lo crea. */
function resolver_jugador(PDO $pdo, array $d): int
{
    if ($d['nuevo_jugador'] === '') {
        return $d['id_jugador'];
    }
    $st = $pdo->prepare('SELECT id FROM jugadores WHERE nombre = ?');
    $st->execute([$d['nuevo_jugador']]);
    $id = $st->fetchColumn();
    if ($id) {
        return (int)$id;
    }
    $pdo->prepare('INSERT INTO jugadores (nombre) VALUES (?)')->execute([$d['nuevo_jugador']]);
    return (int)$pdo->lastInsertId();
}
