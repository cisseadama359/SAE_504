<?php
    $title = $title ?? ($article['title'] ?? ($appName ?? 'Ragebait IA'));
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (isset($noindex) && $noindex): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <title><?= htmlspecialchars($title, ENT_QUOTES) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/"><?= htmlspecialchars($appName, ENT_QUOTES) ?></a>
    </div>
</nav>
<main class="container mb-5">
    <?= $content ?>
</main>
<footer class="text-center text-muted py-3">
    <small>Projet SAE 504 – robot journaliste IA</small>
</footer>
</body>
</html>

