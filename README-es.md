# Guía de Ejemplo: CRUD Simple en PHP con MVC

[Read in English](README.md)

Este proyecto es una guía práctica paso a paso para construir un **CRUD (Create, Read, Update, Delete)** sencillo en **PHP puro** siguiendo el patrón de arquitectura **MVC (Modelo-Vista-Controlador)** y usando **PDO** para conectarse a MySQL.

## 1. Estructura del proyecto

```text
simple-crud-php-mvc/
├── index.php                  # Front Controller (punto de entrada y enrutador)
├── database.sql               # Script SQL para crear la base de datos y la tabla users
├── LICENSE                    # Licencia MIT
├── model/
│   ├── Database.php           # Conexión a MySQL mediante PDO
│   └── UserModel.php          # Consultas SQL (CRUD) sobre la tabla users
├── controller/
│   └── UserController.php     # Lógica de control, validaciones y flujo de vistas
└── view/
    ├── layout/
    │   ├── header.php         # Encabezado HTML base
    │   └── footer.php         # Cierre del documento HTML
    └── users/
        ├── index.php          # Listado de usuarios (Read)
        ├── create.php         # Formulario de creación (Create)
        └── edit.php           # Formulario de edición (Update)
```

## 2. Flujo de una petición MVC

```text
Navegador -> index.php?action=... -> UserController -> UserModel -> MySQL
                                           │
                                           ▼
                                     view/users/*.php -> Respuesta HTML
```

## 3. Guía paso a paso del código y documentación oficial de PHP

### Paso 1: Crear la base de datos (`database.sql`)

Define la base de datos `test` y la tabla `users` con las columnas `id`, `name`, `age` y `email`.

### Paso 2: Conexión a MySQL (`model/Database.php`)

Crea una clase que devuelve una única instancia activa de `PDO` configurada para lanzar excepciones en errores y desactivar la emulación de sentencias preparadas:

```php
declare(strict_types=1);

class Database {
  private ?PDO $connection = null;

  public function getConnection(): PDO {
    if ($this->connection === null) {
      $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ];
      $this->connection = new PDO($dsn, $this->username, $this->password, $options);
    }

    return $this->connection;
  }
}
```

Documentación oficial usada en este paso:

- [`declare(strict_types=1)`](https://www.php.net/manual/es/language.types.declarations.php#language.types.declarations.strict): activa el tipado estricto en el archivo.
- [PDO (PHP Data Objects)](https://www.php.net/manual/es/book.pdo.php): capa de abstracción para acceso a bases de datos.
- [DSN de MySQL en PDO](https://www.php.net/manual/es/ref.pdo-mysql.connection.php): formato de cadena de conexión `mysql:host=...;dbname=...;charset=...`.
- [Constantes predefinidas de PDO](https://www.php.net/manual/es/pdo.constants.php): `PDO::ATTR_ERRMODE`, `PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE`, `PDO::FETCH_ASSOC`, `PDO::ATTR_EMULATE_PREPARES`.

### Paso 3: Modelo de usuarios (`model/UserModel.php`)

Centraliza todas las operaciones SQL de la tabla `users` usando consultas preparadas con marcadores con nombre (`:id`, `:name`, `:age`, `:email`):

- `getAll()`: ejecuta un `SELECT` con `query()` y devuelve todas las filas con `fetchAll()`.
- `getById(int $id)`: prepara y ejecuta un `SELECT ... WHERE id = :id` y devuelve una fila con `fetch()` o `null`.
- `create(...)`, `update(...)`, `delete(...)`: usan `prepare()` + `execute()` para proteger contra inyección SQL.

Documentación oficial usada en este paso:

- [`require_once`](https://www.php.net/manual/es/function.require-once.php) y [`__DIR__`](https://www.php.net/manual/es/language.constants.magic.php): inclusión segura de archivos usando rutas absolutas relativas al archivo actual.
- [`PDO::query()`](https://www.php.net/manual/es/pdo.query.php): ejecuta una consulta SQL directa sin parámetros externos.
- [`PDO::prepare()`](https://www.php.net/manual/es/pdo.prepare.php) y [`PDOStatement::execute()`](https://www.php.net/manual/es/pdostatement.execute.php): sentencias preparadas con parámetros enlazados.
- [`PDOStatement::fetch()`](https://www.php.net/manual/es/pdostatement.fetch.php) y [`PDOStatement::fetchAll()`](https://www.php.net/manual/es/pdostatement.fetchall.php): obtención de resultados como arrays asociativos.

### Paso 4: Controlador (`controller/UserController.php`)

Coordina las acciones del CRUD (`index`, `create`, `store`, `edit`, `update`, `delete`):

1. Lee parámetros de entrada desde `$_GET`, `$_POST` y verifica el método HTTP con `$_SERVER['REQUEST_METHOD']`.
2. Valida los datos del formulario en `validateUserInput()` antes de guardar o actualizar.
3. Invoca los métodos de `UserModel` para leer o modificar registros.
4. Carga una vista con `require` o redirige tras una acción `POST` (*Post/Redirect/Get*) usando `header('Location: ...')` y `exit`.

Documentación oficial usada en este paso:

- [Variables superglobales (`$_GET`, `$_POST`, `$_SERVER`)](https://www.php.net/manual/es/language.variables.superglobals.php): acceso a datos de la petición HTTP.
- [`filter_input()`](https://www.php.net/manual/es/function.filter-input.php) y [`filter_var()`](https://www.php.net/manual/es/function.filter-var.php): validación de enteros (`FILTER_VALIDATE_INT`) y correos (`FILTER_VALIDATE_EMAIL`).
- [`trim()`](https://www.php.net/manual/es/function.trim.php) y [`mb_strlen()`](https://www.php.net/manual/es/function.mb-strlen.php): limpieza de espacios y conteo de caracteres multibyte (UTF-8).
- [`header()`](https://www.php.net/manual/es/function.header.php) y [`exit`](https://www.php.net/manual/es/function.exit.php): redirección HTTP segura tras procesar formularios.
- [Tipo de retorno `never`](https://www.php.net/manual/es/language.types.never.php): indica que `redirect()` siempre termina la ejecución.
- [`require`](https://www.php.net/manual/es/function.require.php): carga la plantilla PHP de la vista correspondiente.

### Paso 5: Vistas HTML vanilla (`view/`)

Las vistas solo se encargan de mostrar los datos preparados por el controlador:

- `view/layout/header.php` y `view/layout/footer.php`: estructura base HTML5 reutilizada por todas las pantallas.
- `view/users/index.php`: recorre `$users` en una tabla HTML y usa un formulario `POST` para eliminar.
- `view/users/create.php` y `view/users/edit.php`: muestran posibles errores de validación y conservan los valores ingresados.

Documentación oficial usada en este paso:

- [`htmlspecialchars()`](https://www.php.net/manual/es/function.htmlspecialchars.php): escapa caracteres especiales (`ENT_QUOTES`, `'UTF-8'`) para evitar ataques XSS.
- [Etiqueta corta de impresión `<?=`](https://www.php.net/manual/es/language.basic-syntax.phptags.php): forma concisa de imprimir valores en plantillas HTML.
- [Sintaxis alternativa de estructuras de control (`if: ... endif;`, `foreach: ... endforeach;`)](https://www.php.net/manual/es/control-structures.alternative-syntax.php): mejora la legibilidad al mezclar PHP con HTML.
- [Operador de fusión de null (`??`)](https://www.php.net/manual/es/language.operators.comparison.php#language.operators.comparison.coalesce): asigna valores por defecto cuando una variable no está definida.

### Paso 6: Punto de entrada y enrutador (`index.php`)

Todas las peticiones entran por `index.php?action=<accion>`, se despachan con `match` hacia el método correspondiente de `UserController` y se capturan posibles errores de base de datos con `try / catch (PDOException)`:

```php
$action = (string) ($_GET['action'] ?? 'index');

try {
  $controller = new UserController();

  match ($action) {
    'index' => $controller->index(),
    'create' => $controller->create(),
    'store' => $controller->store(),
    'edit' => $controller->edit(),
    'update' => $controller->update(),
    'delete' => $controller->delete(),
    default => $controller->index(),
  };
} catch (PDOException $e) {
  http_response_code(500);
  // Muestra mensaje de error amigable
}
```

Documentación oficial usada en este paso:

- [Expresión `match`](https://www.php.net/manual/es/control-structures.match.php): enrutamiento estricto y conciso disponible desde PHP 8.0.
- [Excepciones (`try / catch`)](https://www.php.net/manual/es/language.exceptions.php) y [`PDOException`](https://www.php.net/manual/es/class.pdoexception.php): captura errores de conexión o consultas SQL.
- [`http_response_code()`](https://www.php.net/manual/es/function.http-response-code.php): envía el código de estado HTTP `500` cuando falla la base de datos.

## 4. Rutas (Acciones) del CRUD

| Acción (`?action=...`) | Método HTTP | Método del controlador | Propósito |
| :--- | :--- | :--- | :--- |
| `index` (por defecto) | `GET` | `UserController::index()` | Listar todos los usuarios |
| `create` | `GET` | `UserController::create()` | Mostrar formulario de nuevo usuario |
| `store` | `POST` | `UserController::store()` | Validar y guardar el nuevo usuario |
| `edit&id=1` | `GET` | `UserController::edit()` | Mostrar formulario para editar un usuario |
| `update` | `POST` | `UserController::update()` | Validar y actualizar el usuario |
| `delete` | `POST` | `UserController::delete()` | Eliminar un usuario por ID |

## 5. Requisitos e instalación paso a paso

1. **Requisitos**: PHP 8.1 o superior (con extensión `pdo_mysql`) y MySQL / MariaDB (por ejemplo, WAMP, XAMPP o Laragon).
2. **Crear la base de datos**: Importa el archivo `database.sql` desde phpMyAdmin o desde consola:

   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configurar credenciales**: Si tu usuario o contraseña de MySQL son distintos de `root` y contraseña vacía, edita las propiedades de conexión en `model/Database.php`.
4. **Ejecutar el proyecto**:
   - Con Apache/WAMP: abre `http://localhost/simple-crud-php-mvc/`
   - O con el [servidor web integrado de PHP](https://www.php.net/manual/es/features.commandline.webserver.php):

     ```bash
     php -S localhost:8000
     ```

     y abre `http://localhost:8000` en tu navegador.

## 6. Licencia

Este proyecto está bajo la licencia [MIT](LICENSE).
