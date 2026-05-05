<?php
$pageTitle = 'Accueil';
$activePage = 'home';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav>
    <span class="brand">📚 Bibliothèque</span>
    <a href="index.php" class="active">Accueil</a>
    <a href="livres/index.php">Livres</a>
    <a href="auteurs/index.php">Auteurs</a>
    <a href="categories/index.php">Catégories</a>
</nav>

<div class="container">
    <h1>Bienvenue dans la Bibliothèque</h1>

    <div class="grid-3">
        <div class="home-card">
            <div class="icon">📖</div>
            <h2>Livres</h2>
            <p style="color:#666;margin-bottom:1rem;font-size:.9rem;">Gérer le catalogue des livres disponibles</p>
            <a href="livres/index.php" class="btn btn-primary">Voir les livres</a>
            <a href="livres/create.php" class="btn btn-success">Ajouter</a>
        </div>

        <div class="home-card">
            <div class="icon">✍️</div>
            <h2>Auteurs</h2>
            <p style="color:#666;margin-bottom:1rem;font-size:.9rem;">Gérer la liste des auteurs</p>
            <a href="auteurs/index.php" class="btn btn-primary">Voir les auteurs</a>
            <a href="auteurs/create.php" class="btn btn-success">Ajouter</a>
        </div>

        <div class="home-card">
            <div class="icon">🏷️</div>
            <h2>Catégories</h2>
            <p style="color:#666;margin-bottom:1rem;font-size:.9rem;">Gérer les catégories de livres</p>
            <a href="categories/index.php" class="btn btn-primary">Voir les catégories</a>
            <a href="categories/create.php" class="btn btn-success">Ajouter</a>
        </div>
    </div>
</div>

</body>
</html>
