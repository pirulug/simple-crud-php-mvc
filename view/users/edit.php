<?php
/**
 * Step 5: Edit User View - UPDATE (View Layer)
 *
 * Displays the current $user data and submits updates via POST to index.php?action=update.
 * - Docs htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
 * - Docs alternative syntax: https://www.php.net/manual/en/control-structures.alternative-syntax.php
 */
require __DIR__ . '/../layout/header.php';
?>

<h1>Edit User #<?= (int) $user['id'] ?></h1>
<p><a href="index.php">Back to list</a></p>

<?php if (!empty($errors)): ?>
  <p><strong>Please fix the following errors:</strong></p>
  <ul>
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form action="index.php?action=update" method="POST">
  <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

  <p>
    <label for="name">Name:</label><br>
    <input
      type="text"
      id="name"
      name="name"
      maxlength="100"
      required
      value="<?= htmlspecialchars((string) ($user['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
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
      value="<?= htmlspecialchars((string) ($user['age'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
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
      value="<?= htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >
  </p>

  <p>
    <button type="submit">Update user</button>
    <a href="index.php">Cancel</a>
  </p>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
