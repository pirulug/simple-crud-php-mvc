# Example Guide: Simple PHP MVC CRUD

[Leer en Español](README-es.md)

This project is a step-by-step hands-on guide to building a simple **CRUD (Create, Read, Update, Delete)** application in **plain PHP** using the **MVC (Model-View-Controller)** architectural pattern and **PDO** for MySQL.

## 1. Project Structure

```text
simple-crud-php-mvc/
├── index.php                  # Front Controller (single entry point & router)
├── database.sql               # SQL script to create the database and users table
├── LICENSE                    # MIT License
├── model/
│   ├── Database.php           # MySQL PDO connection handler
│   └── UserModel.php          # SQL CRUD queries for the users table
├── controller/
│   └── UserController.php     # Request handling, validation, and view dispatching
└── view/
    ├── layout/
    │   ├── header.php         # Shared HTML header
    │   └── footer.php         # Shared HTML closing tags
    └── users/
        ├── index.php          # Users list (Read)
        ├── create.php         # Create user form (Create)
        └── edit.php           # Edit user form (Update)
```

## 2. MVC Request Lifecycle

```text
Browser -> index.php?action=... -> UserController -> UserModel -> MySQL
                                         │
                                         ▼
                                   view/users/*.php -> HTML Response
```

## 3. Step-by-Step Code Walkthrough & Official PHP Documentation

### Step 1: Create the Database (`database.sql`)

Creates the `test` database and the `users` table with `id`, `name`, `age`, and `email` columns.

### Step 2: MySQL Connection (`model/Database.php`)

Provides a single active `PDO` instance configured to throw exceptions on errors and use native prepared statements:

- [`declare(strict_types=1)`](https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.strict): enables strict typing in the file.
- [PDO (PHP Data Objects)](https://www.php.net/manual/en/book.pdo.php): database access abstraction layer.
- [PDO MySQL DSN](https://www.php.net/manual/en/ref.pdo-mysql.connection.php): connection string format `mysql:host=...;dbname=...;charset=...`.
- [PDO Predefined Constants](https://www.php.net/manual/en/pdo.constants.php): `PDO::ATTR_ERRMODE`, `PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE`, `PDO::FETCH_ASSOC`, `PDO::ATTR_EMULATE_PREPARES`.

### Step 3: User Model (`model/UserModel.php`)

Encapsulates all SQL queries for `users` using named prepared statements (`:id`, `:name`, `:age`, `:email`):

- [`require_once`](https://www.php.net/manual/en/function.require-once.php) and [`__DIR__`](https://www.php.net/manual/en/language.constants.magic.php): safe file inclusion relative to the current file.
- [`PDO::query()`](https://www.php.net/manual/en/pdo.query.php): runs a direct SQL query without user parameters.
- [`PDO::prepare()`](https://www.php.net/manual/en/pdo.prepare.php) and [`PDOStatement::execute()`](https://www.php.net/manual/en/pdostatement.execute.php): prepared statements to prevent SQL injection.
- [`PDOStatement::fetch()`](https://www.php.net/manual/en/pdostatement.fetch.php) and [`PDOStatement::fetchAll()`](https://www.php.net/manual/en/pdostatement.fetchall.php): fetches rows as associative arrays.

### Step 4: Controller (`controller/UserController.php`)

Handles all CRUD actions (`index`, `create`, `store`, `edit`, `update`, `delete`), validates input, calls `UserModel`, and loads views or redirects (*Post/Redirect/Get*):

- [Superglobals (`$_GET`, `$_POST`, `$_SERVER`)](https://www.php.net/manual/en/language.variables.superglobals.php): reads HTTP request parameters and method.
- [`filter_input()`](https://www.php.net/manual/en/function.filter-input.php) and [`filter_var()`](https://www.php.net/manual/en/function.filter-var.php): validates integers (`FILTER_VALIDATE_INT`) and email addresses (`FILTER_VALIDATE_EMAIL`).
- [`trim()`](https://www.php.net/manual/en/function.trim.php) and [`mb_strlen()`](https://www.php.net/manual/en/function.mb-strlen.php): trims whitespace and measures UTF-8 string length.
- [`header()`](https://www.php.net/manual/en/function.header.php), [`exit`](https://www.php.net/manual/en/function.exit.php), and [`never` return type](https://www.php.net/manual/en/language.types.never.php): performs HTTP redirects and stops execution.
- [`require`](https://www.php.net/manual/en/function.require.php): loads the PHP view template.

### Step 5: Vanilla HTML Views (`view/`)

Renders data passed by the controller using plain HTML with no CSS:

- [`htmlspecialchars()`](https://www.php.net/manual/en/function.htmlspecialchars.php): escapes output (`ENT_QUOTES`, `'UTF-8'`) to prevent XSS.
- [Short echo tag `<?=`](https://www.php.net/manual/en/language.basic-syntax.phptags.php): concise output in HTML templates.
- [Alternative syntax for control structures (`if: ... endif;`, `foreach: ... endforeach;`)](https://www.php.net/manual/en/control-structures.alternative-syntax.php): cleaner HTML + PHP templates.
- [Null coalescing operator (`??`)](https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce): provides default fallback values.

### Step 6: Front Controller / Router (`index.php`)

Routes all requests through `index.php?action=<action>` and handles database exceptions:

- [`match` expression](https://www.php.net/manual/en/control-structures.match.php): strict, concise action routing (PHP 8.0+).
- [Exceptions (`try / catch`)](https://www.php.net/manual/en/language.exceptions.php) and [`PDOException`](https://www.php.net/manual/en/class.pdoexception.php): catches database connection or query errors.
- [`http_response_code()`](https://www.php.net/manual/en/function.http-response-code.php): sets HTTP `500` status on database failure.

## 4. CRUD Routes (Actions)

| Action (`?action=...`) | HTTP Method | Controller Method | Purpose |
| :--- | :--- | :--- | :--- |
| `index` (default) | `GET` | `UserController::index()` | List all users |
| `create` | `GET` | `UserController::create()` | Show create user form |
| `store` | `POST` | `UserController::store()` | Validate and insert a new user |
| `edit&id=1` | `GET` | `UserController::edit()` | Show edit user form |
| `update` | `POST` | `UserController::update()` | Validate and update the user |
| `delete` | `POST` | `UserController::delete()` | Delete a user by ID |

## 5. Setup & Running Locally

1. **Requirements**: PHP 8.1+ (with `pdo_mysql` enabled) and MySQL / MariaDB (e.g., WAMP, XAMPP, or Laragon).
2. **Import the database**: Run `database.sql` in phpMyAdmin or from the terminal:

   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configure credentials**: Update the connection properties in `model/Database.php` if your MySQL user/password differ from `root` with an empty password.
4. **Run the app**:
   - With Apache/WAMP: open `http://localhost/simple-crud-php-mvc/`
   - Or with [PHP's built-in web server](https://www.php.net/manual/en/features.commandline.webserver.php):

     ```bash
     php -S localhost:8000
     ```

     and open `http://localhost:8000`.

## 6. License

This project is licensed under the [MIT](LICENSE) License.
