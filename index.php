<?php
/**
 * index.php - VERSION 1 (SANS MVC)
 * ------------------------------------
 * Volontairement, tout est ici dans le même fichier : la connexion,
 * les requêtes SQL, la logique (quelle catégorie afficher) et le
 * HTML. On ne sépare pas en Modèle/Vue/Contrôleur pour cette version.
 * Le menu reste néanmoins DYNAMIQUE : il est généré par une boucle
 * PHP sur le résultat d'une requête SQL, jamais écrit en dur.
 */

require_once 'connexion.php';

// 1) On récupère TOUTES les catégories -> pour construire le menu
$stmtCategories = $pdo->query("SELECT * FROM Categorie ORDER BY id ASC");
$categories = $stmtCategories->fetchAll();

// 2) On regarde si l'utilisateur a cliqué sur une catégorie précise
$categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

// 3) On récupère les articles à afficher, selon le cas
if ($categorieActive === null) {
    // Accueil : tous les articles, toutes catégories confondues
    $sqlArticles = "SELECT a.*, c.libelle AS categorieLibelle
                    FROM Article a
                    LEFT JOIN Categorie c ON a.categorie = c.id
                    ORDER BY a.dateCreation DESC";
    $stmtArticles = $pdo->query($sqlArticles);
} else {
    // Une seule catégorie : uniquement ses articles
    $sqlArticles = "SELECT a.*, c.libelle AS categorieLibelle
                    FROM Article a
                    LEFT JOIN Categorie c ON a.categorie = c.id
                    WHERE a.categorie = :id
                    ORDER BY a.dateCreation DESC";
    $stmtArticles = $pdo->prepare($sqlArticles);
    $stmtArticles->execute(['id' => $categorieActive]);
}
$articles = $stmtArticles->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités Polytechniciennes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <h1>Actualités Polytechniciennes</h1>
</header>

<nav class="main-nav">
    <ul>
        <li>
            <a href="index.php" class="<?= $categorieActive === null ? 'active' : '' ?>">
                Accueil
            </a>
        </li>
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="index.php?categorie=<?= (int) $cat['id'] ?>"
                   class="<?= ($categorieActive == $cat['id']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<main class="content">
    <h2>Les dernières actualités</h2>

    <?php if (empty($articles)): ?>
        <p class="no-article">Aucun article disponible pour le moment dans cette catégorie.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <article class="article-card" data-id="<?= (int) $article['id'] ?>">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <p class="article-meta">
                    <span class="badge"><?= htmlspecialchars($article['categorieLibelle'] ?? 'Sans catégorie') ?></span>
                    <span class="date"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></span>
                </p>
                <p class="article-contenu">
                    <?= nl2br(htmlspecialchars(mb_strimwidth($article['contenu'], 0, 250, '...'))) ?>
                </p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <p>Copyright &copy; DGI <?= date('Y') ?></p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
