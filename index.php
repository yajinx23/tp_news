<?php
require 'connexion.php';
require 'modeles/Categorie.php';
require 'modeles/Article.php';

$categories = getCategories($pdo);
$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

$articles = $categorieId
    ? getArticlesByCategorie($pdo, $categorieId)
    : getArticles($pdo);

require 'vues/accueil.php';
