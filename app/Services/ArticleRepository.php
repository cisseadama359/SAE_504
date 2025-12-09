<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

class ArticleRepository
{
    public function __construct(private readonly ?PDO $pdo = null)
    {
    }

    public function listPublished(int $limit = 10): array
    {
        $pdo = $this->pdo ?? Database::pdo();
        if (!$pdo) {
            return $this->sampleArticles();
        }

        $stmt = $pdo->prepare('SELECT * FROM articles WHERE published_at IS NOT NULL ORDER BY published_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        return $rows ?: $this->sampleArticles();
    }

    public function findBySlug(string $slug): ?array
    {
        $pdo = $this->pdo ?? Database::pdo();
        if (!$pdo) {
            return $this->matchSample($slug);
        }

        $stmt = $pdo->prepare('SELECT * FROM articles WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        if (!$row) {
            return $this->matchSample($slug);
        }

        $row['debunk'] = $this->findDebunk($row['id'], $pdo);
        return $row;
    }

    private function findDebunk(int $articleId, PDO $pdo): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM debunks WHERE article_id = :id LIMIT 1');
        $stmt->execute(['id' => $articleId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function sampleArticles(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'orage-solaire-cataclysmique',
                'title' => 'Alerte : un orage solaire “cataclysmique” menace nos routeurs Wi-Fi !',
                'hook' => 'Les ingénieurs redoutent un effondrement total des box Internet dès cette nuit...',
                'body' => "En réalité, les éjections de masse coronale actuelles pourraient causer des perturbations mineures sur certains satellites.\nLes agences spatiales recommandent de surveiller les communications mais ne prévoient pas de panne généralisée.\nSources : ESA, NOAA.",
                'source_url' => 'https://example.com/article-source',
                'published_at' => date('Y-m-d H:i:s'),
                'debunk' => [
                    'angle' => 'Confusion entre orage géomagnétique et panne locale Wi-Fi.',
                    'content' => "Les routeurs Wi-Fi domestiques ne sont pas directement touchés par les tempêtes solaires.\nL’impact concerne surtout les satellites et, indirectement, certains réseaux électriques à haute tension.",
                ],
            ],
        ];
    }

    private function matchSample(string $slug): ?array
    {
        foreach ($this->sampleArticles() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }

        return null;
    }
}

