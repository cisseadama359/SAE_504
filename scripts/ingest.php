<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Services\ArticleRepository;
use App\Services\LLMClient;
use App\Services\NewsClient;
use Dotenv\Dotenv;

if (file_exists(__DIR__ . '/../.env')) {
    Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
}

$news = new NewsClient();
$llm = new LLMClient();
$repo = new ArticleRepository();

// 1) Récupère des sujets d'actualité
$headlines = $news->topHeadlines('technologie', 3);

// 2) Pour chaque sujet, générer titre/accroche/corps (esquisse)
foreach ($headlines as $item) {
    $messages = [
        ['role' => 'system', 'content' => 'Tu es un rédacteur "rage bait sourcé". Titre choc + accroche anxiogène mais contenu factuel cité. Introduis un contresens technique identifiable.'],
        ['role' => 'user', 'content' => 'Titre source : ' . ($item['title'] ?? '') . "\nDescription : " . ($item['description'] ?? '') . "\nURL : " . ($item['url'] ?? '')],
    ];

    $answer = $llm->generate($messages);
    // TODO: parser $answer['content'] pour remplir (title, hook, body, debunk) puis insérer en base
}

echo "Ingestion terminée (démo). Ajoutez la persistance PDO dans ArticleRepository.\n";

