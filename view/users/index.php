<?php
/**
 * Step 5: Users List View - READ (View Layer)
 *
 * - require includes the shared header and footer templates.
 *   Docs: https://www.php.net/manual/en/function.require.php
 * - Alternative syntax (if: ... endif; and foreach: ... endforeach;) is ideal for HTML templates.
 *   Docs: https://www.php.net/manual/en/control-structures.alternative-syntax.php
 * - htmlspecialchars() escapes output from the database to prevent XSS.
 *   Docs: https://www.php.net/manual/en/function.htmlspecialchars.php
 */
require __DIR__ . '/../layout/header.php';
?>

<h1>Users (MVC CRUD)</h1>
<p><a href="index.php?action=create">+ New user</a></p>

<?php if (!empty($message)): ?>
  <p><strong><?= htmlspecialchars($message['text'], ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php endif; ?>

<?php if (empty($users)): ?>
  <p>No users registered yet. Create the first one using the link above.</p>
<?php else: ?>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Email</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td><?= (int) $user['id'] ?></td>
          <td><?= htmlspecialchars((string) $user['name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= (int) $user['age'] ?></td>
          <td><?= htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <a href="index.php?action=edit&id=<?= (int) $user['id'] ?>">Edit</a>
            <form action="index.php?action=delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
              <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
              <button type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
