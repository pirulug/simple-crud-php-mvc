<?php
/**
 * Step 5: Partial View - Base HTML Header (View Layer)
 *
 * - Short echo tag <?= ... ?> is shorthand for <?php echo ... ?>.
 *   Docs: https://www.php.net/manual/en/language.basic-syntax.phptags.php
 * - htmlspecialchars() escapes special characters to prevent XSS.
 *   Docs: https://www.php.net/manual/en/function.htmlspecialchars.php
 * - Null coalescing operator (??) provides a default title if $pageTitle is unset.
 *   Docs: https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'PHP MVC CRUD', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
  <main>
