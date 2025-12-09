# SAE 504

Structure minimale en PHP natif pour générer des articles “rage bait sourcés” et une page débunk.

## Prérequis
- PHP 8.1+
- Composer
- MySQL

## Installation rapide
```bash
composer install
cp env.example .env   # adapter vos clés
php -S localhost:8000 -t public
```

## Arborescence
- `public/index.php` : front controller.
- `app/router.php` / `app/routes.php` : mini-routeur.
- `app/views` : vues PHP (Bootstrap).
- `app/Controllers` : contrôleurs.
- `app/Services` : PDO/clients API (LLM, News).
- `scripts/ingest.php` : esquisse de tâche cron pour ingestion/génération.

## À compléter
- Créer les tables `articles` et `debunks` (voir `ArticleRepository`).
- Finaliser la persistance dans `ArticleRepository` (insert/update).
- Parser la réponse LLM dans `scripts/ingest.php`.
- Ajouter la gestion du dédoublonnage (hash URL/titre).
- Intégrer la publication sur X/Twitter (optionnel).

