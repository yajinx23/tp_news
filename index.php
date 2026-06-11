<?php
require 'connexion.php';

$categories = $pdo->query('SELECT * FROM Categorie')->fetchAll();

$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

if ($categorieId) {
    $stmt = $pdo->prepare('SELECT * FROM Article WHERE categorie = ? ORDER BY dateCreation DESC');
    $stmt->execute([$categorieId]);
} else {
    $stmt = $pdo->query('SELECT * FROM Article ORDER BY dateCreation DESC');
}

$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Actualités Polytechniciennes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Actualités Polytechniciennes</h1>
    </header>

    <nav>
        <a href="index.php" class="<?= $categorieId === null ? 'active' : '' ?>">Accueil</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="index.php?categorie=<?= $categorie['id'] ?>" class="<?= $categorieId == $categorie['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($categorie['libelle']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <main>
        <h2>Les dernières actualités</h2>

        <?php if (empty($articles)): ?>
            <p class="vide">Aucune actualité pour le moment.</p>
        <?php endif; ?>

        <?php foreach ($articles as $article): ?>
            <div class="article">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>
