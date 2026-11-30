# Última Burbuja · TP4 — ABM con PHP y MySQL

Trabajo práctico 4 de Info Aplicada 1 (UNA 2026). Es la continuación del TP3
(el minijuego en p5.js): el **ranking de puntajes** del juego se guarda en una
base de datos MySQL y se gestiona con un ABM completo en PHP. El juego y el ABM
usan la misma base: lo que se guarda desde el juego aparece en el ABM, y lo que
se edita o se borra en el ABM cambia el ranking del juego.

## Qué hace

Un ABM (Alta, Baja, Modificación y Listado) sobre la entidad **puntajes**,
relacionada con la tabla **jugadores** mediante una clave foránea.

| Acción | Archivo | Qué hace |
|---|---|---|
| Listado | `index.php` | Tabla con todos los puntajes (JOIN con jugadores), ordenados de mayor a menor |
| Alta | `alta.php` | Formulario que inserta un puntaje nuevo (se puede elegir un jugador o crear uno) |
| Modificación | `editar.php` | Formulario precargado que actualiza un puntaje existente |
| Baja | `eliminar.php` | Elimina un puntaje por su id (solo por POST, con token de seguridad) |

## Integración con el juego

Al terminar una partida (ganes o pierdas), el juego pide el nombre del jugador y
guarda el puntaje en la base de datos:

1. `juego/sketch.js` envía por `fetch` un JSON (nombre, puntaje, burbujas, sala, resultado) a `guardar_puntaje.php`.
2. `guardar_puntaje.php` valida los datos con las mismas funciones del ABM (`validar_puntaje()`), busca o crea al jugador (`resolver_jugador()`) y hace el `INSERT` con una consulta preparada.
3. `ranking.php` devuelve los 5 mejores puntajes en JSON y el juego los muestra en la pantalla final.

Si el juego no logra conectarse con el servidor, muestra un aviso y usa el ranking
guardado en el navegador como respaldo.

## Estructura

```
tp4-ultima-burbuja/
├── conexion.php          Conexión a MySQL con PDO
├── index.php             Listado
├── alta.php              Alta
├── editar.php            Modificación
├── eliminar.php          Baja
├── guardar_puntaje.php   Recibe los puntajes que manda el juego (JSON)
├── ranking.php           Devuelve el top 5 en JSON para el juego
├── database.sql          Estructura de las tablas + datos de prueba
├── css/
│   └── estilos.css       Hoja de estilos
├── includes/             Templates y funciones compartidas
│   ├── header.php        Cabecera HTML
│   ├── nav.php           Navegación
│   ├── footer.php        Pie de página
│   ├── form_puntaje.php  Formulario (lo usan alta y editar)
│   └── funciones.php     Escape de HTML, validación, CSRF, mensajes
└── juego/                El juego Última Burbuja (p5.js), conectado a la base
    ├── index.html
    ├── style.css
    └── sketch.js
```

## Base de datos

- `jugadores` (`id`, `nombre` único, `fecha_alta`)
- `puntajes` (`id`, `id_jugador` → FK a `jugadores.id`, `puntaje`, `burbujas`,
  `sala_alcanzada`, `resultado`, `fecha`)

La relación es de uno a muchos: un jugador puede tener muchos puntajes.
La clave foránea tiene `ON DELETE CASCADE`.

## Cómo ponerlo en marcha localmente

Necesitás un servidor local con PHP 8+ y MySQL. Lo más simple es
[XAMPP](https://www.apachefriends.org) o [MAMP](https://www.mamp.info) (macOS).

1. **Copiá la carpeta** `tp4-ultima-burbuja` dentro de la carpeta pública del servidor
   (`htdocs/`, en XAMPP y en MAMP; en MAMP suele ser `/Applications/MAMP/htdocs`).
2. **Iniciá Apache y MySQL** desde el panel de XAMPP/MAMP.
3. **Importá la base de datos**: abrí phpMyAdmin, pestaña **Importar**, elegí
   `database.sql` y ejecutá. Se crea la base `ultima_burbuja` con sus tablas y datos de prueba.
4. **Revisá `conexion.php`** y ajustá usuario, contraseña y puerto si hace falta:
   - XAMPP: usuario `root`, contraseña vacía, puerto `3306`
   - MAMP: usuario `root`, contraseña `root`, puerto `8889`
5. **Abrí el ABM** en el navegador:
   - XAMPP: `http://localhost/tp4-ultima-burbuja/`
   - MAMP: `http://localhost:8888/tp4-ultima-burbuja/`
6. **Abrí el juego** desde el mismo servidor (no con doble clic sobre el archivo,
   porque necesita comunicarse con PHP):
   - XAMPP: `http://localhost/tp4-ultima-burbuja/juego/`
   - MAMP: `http://localhost:8888/tp4-ultima-burbuja/juego/`

### Cómo probar la integración

1. Jugá una partida hasta que termine (podés dejar que se acabe el oxígeno).
2. Escribí un nombre y tocá **Guardar puntaje**.
3. Abrí el listado (`index.php`) y recargá: el puntaje aparece en la tabla.

## Decisiones técnicas

- **PDO con sentencias preparadas** en todas las consultas: previene inyección SQL.
- **`htmlspecialchars` (función `e()`)** en todo lo que se imprime: previene XSS.
- **Borrado solo por POST** con **token CSRF**: un link o un sitio externo no puede borrar datos.
- **Patrón Post/Redirect/Get**: después de guardar se redirige al listado, así recargar no reenvía el formulario.
- **Templates con `require`**: cabecera, navegación, pie y formulario se reutilizan en todas las páginas.
- **Validación del lado del servidor** (rangos numéricos, fecha válida, resultado permitido, jugador válido), compartida entre el ABM y el juego.
- **Los endpoints del juego** (`guardar_puntaje.php` y `ranking.php`) responden JSON y reutilizan las funciones del ABM en lugar de duplicar la lógica.

## Limitación conocida

Los puntajes los envía el propio juego desde el navegador, por lo que alguien
que conozca la dirección de `guardar_puntaje.php` podría enviar puntajes falsos.
El servidor valida rangos y formato, pero no puede comprobar que la partida haya
ocurrido. Para este trabajo práctico (entorno local) se acepta esta limitación.

## Autoría

Camilo Vargas — Info Aplicada 1, UNA 2026.
