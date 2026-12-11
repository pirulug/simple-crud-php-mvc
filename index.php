<?php

/**
 * Step 6: Single Entry Point (Front Controller / Router)
 * All requests go through index.php?action=<action>
 */
declare(strict_types=1);

// Loads the main controller once using the current directory's absolute path.
// Docs require_once: https://www.php.net/manual/en/function.require-once.php
// Docs __DIR__: https://www.php.net/manual/en/language.constants.magic.php
require_once __DIR__ . '/controller/UserController.php';

// Null coalescing operator (??): defaults to 'index' when ?action=... is not provided.
// Docs $_GET: https://www.php.net/manual/en/reserved.variables.get.php
// Docs ??: https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce
$action = (string) ($_GET['action'] ?? 'index');

// try/catch block to handle database connection or SQL errors (PDOException).
// Docs exceptions: https://www.php.net/manual/en/language.exceptions.php
// Docs PDOException: https://www.php.net/manual/en/class.pdoexception.php
try {
  $controller = new UserController();

  // match expression (PHP 8.0+): strictly routes the action to the controller method.
  // Docs match: https://www.php.net/manual/en/control-structures.match.php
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
  // Sends HTTP 500 (Internal Server Error) status code.
  // Docs http_response_code: https://www.php.net/manual/en/function.http-response-code.php
  http_response_code(500);
  echo '<h1>Database connection error</h1>';
  echo '<p>Make sure MySQL is running, <code>database.sql</code> has been imported, and credentials in <code>model/Database.php</code> are correct.</p>';
  // htmlspecialchars() escapes the error message to prevent HTML/XSS injection.
  // Docs htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
  echo '<p><small>Technical detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small></p>';
}
