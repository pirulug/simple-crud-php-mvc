<?php
/**
 * Step 5: Create User View - CREATE (View Layer)
 *
 * Submits form data via POST to index.php?action=store.
 * If validation fails, displays $errors and keeps previously entered values in $old.
 * - Docs htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
 * - Docs alternative syntax: https://www.php.net/manual/en/control-structures.alternative-syntax.php
 */
require __DIR__ . '/../layout/header.php';
?>

<h1>New User</h1>
<p><a href="index.php">Back to list</a></p>

<?php if (!empty($errors)): ?>
  <p><strong>Please fix the following errors:</strong></p>
  <ul>
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form action="index.php?action=store" method="POST">
  <p>
    <label for="name">Name:</label><br>
    <input
      type="text"
      id="name"
      name="name"
      maxlength="100"
      required
      value="<?= htmlspecialchars((string) ($old['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >
  </p>

  <p>
    <label for="age">Age:</label><br>
    <input
      type="number"
      id="age"
      name="age"
      min="1"
      max="150"
      required
      value="<?= htmlspecialchars((string) ($old['age'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >
  </p>

  <p>
    <label for="email">Email:</label><br>
    <input
      type="email"
      id="email"
      name="email"
      maxlength="100"
      required
      value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >
  </p>

  <p>
    <button type="submit">Save user</button>
    <a href="index.php">Cancel</a>
  </p>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
