<?php
$host     = "localhost";
$dbname   = "mglsi_news";
$user     = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}


$stmtCategories = $pdo->query("SELECT * FROM Categorie ORDER BY id ASC");
$categories = $stmtCategories->fetchAll();


$categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;


if ($categorieActive === null) {

    $sqlArticles = "SELECT a.*, c.libelle AS categorieLibelle
                    FROM Article a
                    LEFT JOIN Categorie c ON a.categorie = c.id
                    ORDER BY a.dateCreation DESC";
    $stmtArticles = $pdo->query($sqlArticles);
} else {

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
