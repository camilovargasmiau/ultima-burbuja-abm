# Última Burbuja · TP4 — ABM con PHP y MySQL

Trabajo práctico 4 de Info Aplicada 1 (UNA 2026). Es la continuación del TP3
(el minijuego en p5.js): acá se gestiona el **ranking de puntajes** del juego
con un ABM completo en PHP + MySQL.

## Qué hace

Un ABM (Alta, Baja, Modificación y Listado) sobre la entidad **puntajes**,
relacionada con la tabla **jugadores** mediante una clave foránea.

| Acción | Archivo | Qué hace |
|---|---|---|
| Listado | `index.php` | Tabla con todos los puntajes (JOIN con jugadores), ordenados de mayor a menor |
| Alta | `alta.php` | Formulario que inserta un puntaje nuevo (se puede elegir un jugador o crear uno) |
| Modificación | `editar.php` | Formulario precargado que actualiza un puntaje existente |
| Baja | `eliminar.php` | Elimina un puntaje por su id (solo por POST, con token de seguridad) |

## Estructura

```
tp4-ultima-burbuja/
├── conexion.php          Conexión a MySQL con PDO
├── index.php             Listado
├── alta.php              Alta
├── editar.php            Modificación
├── eliminar.php          Baja
├── database.sql          Estructura de las tablas + datos de prueba
├── css/
│   └── estilos.css       Hoja de estilos
└── includes/             Templates y funciones compartidas
    ├── header.php        Cabecera HTML
    ├── nav.php           Navegación
    ├── footer.php        Pie de página
    ├── form_puntaje.php  Formulario (lo usan alta y editar)
    └── funciones.php     Escape de HTML, validación, CSRF, mensajes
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

1. **Copiá la carpeta** `tp4-ultima-burbuja` dentro de la carpeta pública del servidor:
   - XAMPP: `htdocs/`
   - MAMP: `htdocs/`
2. **Iniciá Apache y MySQL** desde el panel de XAMPP/MAMP.
3. **Importá la base de datos**: abrí phpMyAdmin (`http://localhost/phpmyadmin`),
   pestaña **Importar**, elegí `database.sql` y ejecutá. Se crea la base
   `ultima_burbuja` con sus tablas y datos de prueba.
4. **Revisá `conexion.php`** y ajustá usuario, contraseña y puerto si hace falta:
   - XAMPP: usuario `root`, contraseña vacía, puerto `3306`
   - MAMP: usuario `root`, contraseña `root`, puerto `8889`
5. **Abrí el proyecto** en el navegador:
   - XAMPP: `http://localhost/tp4-ultima-burbuja/`
   - MAMP: `http://localhost:8888/tp4-ultima-burbuja/`

## Decisiones técnicas

- **PDO con sentencias preparadas** en todas las consultas: previene inyección SQL.
- **`htmlspecialchars` (función `e()`)** en todo lo que se imprime: previene XSS.
- **Borrado solo por POST** con **token CSRF**: un link o un sitio externo no puede borrar datos.
- **Patrón Post/Redirect/Get**: después de guardar se redirige al listado, así recargar no reenvía el formulario.
- **Templates con `require`**: cabecera, navegación, pie y formulario se reutilizan en todas las páginas.
- **Validación del lado del servidor** (rangos numéricos, fecha válida, resultado permitido, jugador existente).

## Autoría

Camilo Vargas — Info Aplicada 1, UNA 2026.
