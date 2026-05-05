<?php
require_once __DIR__ . '/../models/Auteur.php';

$errors = [];
$nom = $prenom = $nationalite = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom']         ?? '');
    $prenom      = trim($_POST['prenom']      ?? '');
    $nationalite = trim($_POST['nationalite'] ?? '');

    if ($nom === '')         $errors[] = 'Le nom est obligatoire.';
    if ($prenom === '')      $errors[] = 'Le prénom est obligatoire.';
    if ($nationalite === '') $errors[] = 'La nationalité est obligatoire.';

    if (empty($errors)) {
        $auteur = new Auteur();
        if ($auteur->create($nom, $prenom, $nationalite)) {
            header('Location: index.php?success=created');
            exit;
        } else {
            $errors[] = 'Une erreur est survenue lors de l\'ajout.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un auteur</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <span class="brand">📚 Bibliothèque</span>
    <a href="../index.php">Accueil</a>
    <a href="../livres/index.php">Livres</a>
    <a href="index.php" class="active">Auteurs</a>
    <a href="../categories/index.php">Catégories</a>
</nav>

<div class="container">
    <h1>Ajouter un Auteur</h1>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card" style="max-width:520px;">
        <form method="POST" action="create.php" novalidate>
            <div class="form-group">
                <label for="nom">Nom <span style="color:red">*</span></label>
                <input type="text" id="nom" name="nom"
                       value="<?= htmlspecialchars($nom) ?>" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom <span style="color:red">*</span></label>
                <input type="text" id="prenom" name="prenom"
                       value="<?= htmlspecialchars($prenom) ?>" required>
            </div>

            <div class="form-group">
                <label for="nationalite">Nationalité <span style="color:red">*</span></label>
                <input type="text" id="nationalite" name="nationalite"
                       value="<?= htmlspecialchars($nationalite) ?>" required>
            </div>

            <div style="display:flex;gap:.8rem;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success">💾 Enregistrer</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
