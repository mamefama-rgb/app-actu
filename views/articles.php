
<main class="content">
    <h2><?= htmlspecialchars($titrePage) ?></h2>

    <?php if (empty($articles)): ?>
        <p class="no-article">Aucun article disponible pour le moment dans cette catégorie.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <article class="article-card" data-id="<?= (int)$article['id'] ?>">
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
