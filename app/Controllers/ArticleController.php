<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\ArticleRepository;

class ArticleController
{
    public function __construct(private readonly ArticleRepository $repo = new ArticleRepository())
    {
    }

    public function home(): string
    {
        $articles = $this->repo->listPublished(10);
        return render('home', ['articles' => $articles]);
    }

    public function show(?string $slug): string
    {
        if (!$slug) {
            http_response_code(400);
            return render('404', ['path' => '/article']);
        }

        $article = $this->repo->findBySlug($slug);
        if (!$article) {
            http_response_code(404);
            return render('404', ['path' => '/article']);
        }

        return render('article', ['article' => $article]);
    }

    public function debunk(?string $slug, ?string $token): string
    {
        $expected = env('DEBUNK_TOKEN');
        if (!$expected || $token !== $expected) {
            http_response_code(403);
            return render('403', []);
        }

        if (!$slug) {
            http_response_code(400);
            return render('404', ['path' => '/debunk']);
        }

        $article = $this->repo->findBySlug($slug);
        if (!$article || empty($article['debunk'])) {
            http_response_code(404);
            return render('404', ['path' => '/debunk']);
        }

        return render('debunk', ['article' => $article]);
    }
}

