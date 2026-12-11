<?php

/**
 * Step 4: User Controller (Controller Layer)
 * Handles HTTP requests, validates input, coordinates UserModel, and renders Views.
 */
declare(strict_types=1);

require_once __DIR__ . '/../model/UserModel.php';

/**
 * UserController class
 */
class UserController {
  private UserModel $userModel;

  public function __construct() {
    $this->userModel = new UserModel();
  }

  /**
   * READ: Displays the list of all users.
   */
  public function index(): void {
    $users = $this->userModel->getAll();

    // Superglobal $_GET reads query string parameters (?status=...).
    // Docs: https://www.php.net/manual/en/reserved.variables.get.php
    $message = $this->getStatusMessage($_GET['status'] ?? null);

    $pageTitle = 'Users List';

    // require loads the PHP view template using the local variables above.
    // Docs: https://www.php.net/manual/en/function.require.php
    require __DIR__ . '/../view/users/index.php';
  }

  /**
   * CREATE (Form): Displays the empty form to create a new user.
   */
  public function create(): void {
    $errors = [];
    $old = [
      'name' => '',
      'age' => '',
      'email' => '',
    ];

    $pageTitle = 'New User';
    require __DIR__ . '/../view/users/create.php';
  }

  /**
   * CREATE (Store): Validates and inserts a new user submitted via POST.
   */
  public function store(): void {
    // Superglobal $_SERVER['REQUEST_METHOD'] ensures the request uses POST.
    // Docs: https://www.php.net/manual/en/reserved.variables.server.php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('index.php');
    }

    // Superglobal $_POST reads form fields and trim() strips surrounding whitespace.
    // Docs $_POST: https://www.php.net/manual/en/reserved.variables.post.php
    // Docs trim: https://www.php.net/manual/en/function.trim.php
    $name = trim((string) ($_POST['name'] ?? ''));
    $ageRaw = trim((string) ($_POST['age'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = $this->validateUserInput($name, $ageRaw, $email);

    if (!empty($errors)) {
      $old = [
        'name' => $name,
        'age' => $ageRaw,
        'email' => $email,
      ];
      $pageTitle = 'New User';
      require __DIR__ . '/../view/users/create.php';
      return;
    }

    $this->userModel->create($name, (int) $ageRaw, $email);
    $this->redirect('index.php?status=created');
  }

  /**
   * UPDATE (Form): Displays the form populated with the user's current data.
   */
  public function edit(): void {
    // filter_input() reads and validates the GET "id" parameter as an integer.
    // Docs: https://www.php.net/manual/en/function.filter-input.php
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
      $this->redirect('index.php?status=not_found');
    }

    $user = $this->userModel->getById($id);

    if ($user === null) {
      $this->redirect('index.php?status=not_found');
    }

    $errors = [];
    $pageTitle = 'Edit User';
    require __DIR__ . '/../view/users/edit.php';
  }

  /**
   * UPDATE (Save): Validates and updates the user data submitted via POST.
   */
  public function update(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('index.php');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
      $this->redirect('index.php?status=not_found');
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $ageRaw = trim((string) ($_POST['age'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = $this->validateUserInput($name, $ageRaw, $email);

    if (!empty($errors)) {
      $user = [
        'id' => $id,
        'name' => $name,
        'age' => $ageRaw,
        'email' => $email,
      ];
      $pageTitle = 'Edit User';
      require __DIR__ . '/../view/users/edit.php';
      return;
    }

    $this->userModel->update($id, $name, (int) $ageRaw, $email);
    $this->redirect('index.php?status=updated');
  }

  /**
   * DELETE: Deletes a user submitted via POST.
   */
  public function delete(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('index.php');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
      $this->userModel->delete($id);
      $this->redirect('index.php?status=deleted');
    }

    $this->redirect('index.php?status=not_found');
  }

  /**
   * Validates user form fields on the server side.
   *
   * @return array<int, string>
   */
  private function validateUserInput(string $name, string $ageRaw, string $email): array {
    $errors = [];

    // mb_strlen() accurately counts multibyte UTF-8 characters.
    // Docs: https://www.php.net/manual/en/function.mb-strlen.php
    if ($name === '') {
      $errors[] = 'Name is required.';
    } elseif (mb_strlen($name) > 100) {
      $errors[] = 'Name cannot exceed 100 characters.';
    }

    // filter_var() validates values with built-in filters (integer, email, etc.).
    // Docs: https://www.php.net/manual/en/function.filter-var.php
    if ($ageRaw === '' || filter_var($ageRaw, FILTER_VALIDATE_INT) === false) {
      $errors[] = 'Age must be a valid integer.';
    } else {
      $age = (int) $ageRaw;
      if ($age < 1 || $age > 150) {
        $errors[] = 'Age must be between 1 and 150.';
      }
    }

    if ($email === '') {
      $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Email format is invalid.';
    } elseif (mb_strlen($email) > 100) {
      $errors[] = 'Email cannot exceed 100 characters.';
    }

    return $errors;
  }

  /**
   * Maps a URL status code to a user-friendly message.
   */
  private function getStatusMessage(?string $status): ?array {
    $messages = [
      'created' => ['type' => 'success', 'text' => 'User created successfully.'],
      'updated' => ['type' => 'success', 'text' => 'User updated successfully.'],
      'deleted' => ['type' => 'success', 'text' => 'User deleted successfully.'],
      'not_found' => ['type' => 'error', 'text' => 'The requested user does not exist.'],
    ];

    return $status !== null && isset($messages[$status]) ? $messages[$status] : null;
  }

  /**
   * Redirects to a URL (Post/Redirect/Get pattern) and stops execution.
   *
   * Return type never (PHP 8.1+): indicates the function never returns.
   * Docs header: https://www.php.net/manual/en/function.header.php
   * Docs exit: https://www.php.net/manual/en/function.exit.php
   * Docs never: https://www.php.net/manual/en/language.types.never.php
   */
  private function redirect(string $url): never {
    header("Location: {$url}");
    exit;
  }
}
