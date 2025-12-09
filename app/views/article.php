<?php $title = $article['title'] ?? 'Article'; ?>
<article class="card">
    <div class="card-body">
        <h1 class="card-title"><?= htmlspecialchars($article['title'] ?? '', ENT_QUOTES) ?></h1>
        <p class="text-muted"><?= htmlspecialchars($article['hook'] ?? '', ENT_QUOTES) ?></p>
        <div class="card-text">
            <pre style="white-space: pre-wrap; font-family: inherit;"><?= htmlspecialchars($article['body'] ?? '', ENT_QUOTES) ?></pre>
        </div>
        <?php if (!empty($article['source_url'])): ?>
            <p class="mt-3">
                Source : <a href="<?= htmlspecialchars($article['source_url'], ENT_QUOTES) ?>" target="_blank" rel="noopener">lien</a>
            </p>
        <?php endif; ?>
        <?php if (!empty(env('DEBUNK_TOKEN'))): ?>
            <a class="btn btn-outline-secondary btn-sm mt-3" href="/debunk?slug=<?= urlencode($article['slug']) ?>&token=<?= urlencode(env('DEBUNK_TOKEN')) ?>">Voir le débunk</a>
        <?php endif; ?>
    </div>
</article>

