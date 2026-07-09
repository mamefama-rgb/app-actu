
<?php
$categorieActive = $categorieActive ?? null;
$categories = $categories ?? [];
?>
<nav class="main-nav">
    <ul>
        <li>
            <a href="index.php" class="<?= $categorieActive === null ? 'active' : '' ?>">
                Accueil
            </a>
        </li>
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="index.php?categorie=<?= (int)$cat['id'] ?>"
                   class="<?= ($categorieActive !== null && $categorieActive == $cat['id']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
