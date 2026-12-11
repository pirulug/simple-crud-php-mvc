<?php

/**
 * Step 3: User Model (Model Layer)
 * Centralizes all SQL CRUD queries for the "users" table.
 */
declare(strict_types=1);

// require_once includes the file only once; __DIR__ returns the current directory path.
// Docs require_once: https://www.php.net/manual/en/function.require-once.php
// Docs __DIR__: https://www.php.net/manual/en/language.constants.magic.php
require_once __DIR__ . '/Database.php';

/**
 * UserModel class
 * Executes Create, Read, Update, and Delete operations using PDO prepared statements.
 */
class UserModel {
  private PDO $db;

  public function __construct() {
    $database = new Database();
    $this->db = $database->getConnection();
  }

  /**
   * READ: Fetches all users ordered from newest to oldest.
   *
   * @return array<int, array<string, mixed>>
   */
  public function getAll(): array {
    $sql = 'SELECT id, name, age, email FROM users ORDER BY id DESC';

    // PDO::query() is used when the query does not take external parameters.
    // Docs: https://www.php.net/manual/en/pdo.query.php
    $stmt = $this->db->query($sql);

    // PDOStatement::fetchAll() returns all rows from the result set.
    // Docs: https://www.php.net/manual/en/pdostatement.fetchall.php
    return $stmt->fetchAll();
  }

  /**
   * READ (single): Finds a user by ID.
   *
   * @return array<string, mixed>|null
   */
  public function getById(int $id): ?array {
    $sql = 'SELECT id, name, age, email FROM users WHERE id = :id LIMIT 1';

    // PDO::prepare() + execute() safely binds parameters to prevent SQL injection.
    // Docs prepare: https://www.php.net/manual/en/pdo.prepare.php
    // Docs execute: https://www.php.net/manual/en/pdostatement.execute.php
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);

    // PDOStatement::fetch() fetches the next row (or false if not found).
    // Docs: https://www.php.net/manual/en/pdostatement.fetch.php
    $user = $stmt->fetch();

    return $user !== false ? $user : null;
  }

  /**
   * CREATE: Inserts a new user into the database.
   */
  public function create(string $name, int $age, string $email): bool {
    $sql = 'INSERT INTO users (name, age, email) VALUES (:name, :age, :email)';
    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
      ':name' => $name,
      ':age' => $age,
      ':email' => $email,
    ]);
  }

  /**
   * UPDATE: Updates an existing user's data.
   */
  public function update(int $id, string $name, int $age, string $email): bool {
    $sql = 'UPDATE users SET name = :name, age = :age, email = :email WHERE id = :id';
    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
      ':id' => $id,
      ':name' => $name,
      ':age' => $age,
      ':email' => $email,
    ]);
  }

  /**
   * DELETE: Deletes a user by ID.
   */
  public function delete(int $id): bool {
    $sql = 'DELETE FROM users WHERE id = :id';
    $stmt = $this->db->prepare($sql);

    return $stmt->execute([':id' => $id]);
  }
}
