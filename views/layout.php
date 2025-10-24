<?php
$csrf = $csrf ?? ($_SESSION['csrf_token'] ?? '');
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PHP Todo</title>
  <link rel="stylesheet" href="/styles.css" />
</head>
<body>
  <main class="container">
    <?php echo $content ?? ''; ?>
  </main>
</body>
</html>
