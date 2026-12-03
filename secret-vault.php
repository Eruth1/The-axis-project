<?php
$totalFinds = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Secret Vault</title>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      font-family: system-ui, -apple-system, sans-serif;
      background: #111318;
      color: #f3f4f6;
    }

    .vault-box {
      max-width: 480px;
      padding: 2rem;
      border: 1px solid #2a2f3a;
      border-radius: 12px;
      background: #191d24;
      text-align: center;
    }

    .vault-box a {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.6rem 1.1rem;
      border-radius: 8px;
      background: #3b82f6;
      color: #ffffff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <main class="vault-box">
    <h1>You Found the Secret Page</h1>
    <p>You unlocked the hidden Easter egg page.</p>
    <?php if ($totalFinds !== null): ?>
      <p>Total discoveries logged: <?= $totalFinds ?></p>
    <?php endif; ?>
    <a href="/index.php">Teleport Back Home</a>
  </main>
</body>
</html>
