<?php

/**
 * Step 2: Database Connection (Model Layer)
 *
 * Enables strict typing for scalar and return type declarations.
 * Docs: https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.strict
 */
declare(strict_types=1);

/**
 * Database class
 * Manages the MySQL connection using PDO (PHP Data Objects).
 * PDO Docs: https://www.php.net/manual/en/book.pdo.php
 */
class Database {
  private string $host = 'localhost';
  private string $dbName = 'test';
  private string $username = 'root';
  private string $password = '';
  private string $charset = 'utf8mb4';

  // Nullable type (?PDO): holds null before connecting or an active PDO instance.
  // Docs: https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.nullable
  private ?PDO $connection = null;

  /**
   * Returns an active PDO instance (reuses the existing connection if already open).
   */
  public function getConnection(): PDO {
    if ($this->connection === null) {
      // DSN (Data Source Name) for connecting to MySQL via PDO.
      // Docs: https://www.php.net/manual/en/ref.pdo-mysql.connection.php
      $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

      // Recommended PDO options:
      // - ERRMODE_EXCEPTION: throws PDOException on SQL errors.
      // - FETCH_ASSOC: returns rows as associative arrays.
      // - EMULATE_PREPARES => false: uses native MySQL prepared statements.
      // Docs: https://www.php.net/manual/en/pdo.constants.php
      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ];

      // Creates the PDO connection.
      // Docs: https://www.php.net/manual/en/pdo.construct.php
      $this->connection = new PDO($dsn, $this->username, $this->password, $options);
    }

    return $this->connection;
  }
}
