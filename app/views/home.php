<?php $title = 'Articles rage bait'; ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Articles générés</h1>
    </div>
    <?php foreach ($articles as $article): ?>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($article['title'], ENT_QUOTES) ?></h5>
                    <p class="card-text text-muted"><?= htmlspecialchars($article['hook'], ENT_QUOTES) ?></p>
                    <a href="/article?slug=<?= urlencode($article['slug']) ?>" class="btn btn-primary btn-sm">Lire</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

