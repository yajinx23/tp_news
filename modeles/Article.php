<?php

function getArticles(PDO $pdo): array {
    return $pdo->query('SELECT * FROM Article ORDER BY dateCreation DESC')->fetchAll();
}

function getArticlesByCategorie(PDO $pdo, int $categorieId): array {
    $stmt = $pdo->prepare('SELECT * FROM Article WHERE categorie = ? ORDER BY dateCreation DESC');
    $stmt->execute([$categorieId]);
    return $stmt->fetchAll();
}
