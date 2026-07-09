<?php

require_once __DIR__ . '/models/Categorie.php';
require_once __DIR__ . '/models/Article.php';

$categorieModel = new Categorie();
$articleModel   = new Article();


$categories = $categorieModel->getAll();

$categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

if ($categorieActive === null) {

    $titrePage = "Les dernières actualités";
    $articles  = $articleModel->getAll();
} else {

    $categorieInfo = $categorieModel->getById($categorieActive);

    if ($categorieInfo === null) {

        $titrePage = "Catégorie introuvable";
        $articles  = [];
    } else {
        $titrePage = "Les dernières actualités";
        $articles  = $articleModel->getByCategorie($categorieActive);
    }
}

include __DIR__ . '/views/header.php';
include __DIR__ . '/views/nav.php';
include __DIR__ . '/views/articles.php';
include __DIR__ . '/views/footer.php';
