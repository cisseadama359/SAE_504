<?php $title = 'Page introuvable'; ?>
<div class="text-center">
    <h1 class="display-5">404</h1>
    <p class="text-muted">La page <?= htmlspecialchars($path ?? '', ENT_QUOTES) ?> est introuvable.</p>
    <a href="/" class="btn btn-primary btn-sm">Retour à l’accueil</a>
</div>

