<?php
    $title = 'Débunk : ' . ($article['title'] ?? '');
    $noindex = true;
?>
<article class="card border-danger">
    <div class="card-body">
        <h1 class="card-title text-danger">Débunk</h1>
        <h2 class="h5 mb-3"><?= htmlspecialchars($article['title'] ?? '', ENT_QUOTES) ?></h2>
        <?php if (!empty($article['debunk']['angle'])): ?>
            <p class="fw-bold text-muted">Le contresens : <?= htmlspecialchars($article['debunk']['angle'], ENT_QUOTES) ?></p>
        <?php endif; ?>
        <div class="card-text">
            <pre style="white-space: pre-wrap; font-family: inherit;"><?= htmlspecialchars($article['debunk']['content'] ?? '', ENT_QUOTES) ?></pre>
        </div>
    </div>
</article>

