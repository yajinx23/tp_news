<?php

function getCategories(PDO $pdo): array {
    return $pdo->query('SELECT * FROM Categorie')->fetchAll();
}
