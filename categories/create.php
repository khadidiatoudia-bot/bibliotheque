<?php
require_once __DIR__ . '/../models/Categorie.php';

$errors  = [];
$libelle = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');

    if ($libelle === '') $errors[] = 'Le libellé est obligatoire.';

    if (empty($errors)) {
        $categorie = new Categorie();
        if ($categorie->create($libelle)) {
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
    <title>Ajouter une catégorie</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <span class="brand">📚 Bibliothèque</span>
    <a href="../index.php">Accueil</a>
    <a href="../livres/index.php">Livres</a>
    <a href="../auteurs/index.php">Auteurs</a>
    <a href="index.php" class="active">Catégories</a>
</nav>

<div class="container">
    <h1>Ajouter une Catégorie</h1>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card" style="max-width:420px;">
        <form method="POST" action="create.php" novalidate>
            <div class="form-group">
                <label for="libelle">Libellé <span style="color:red">*</span></label>
                <input type="text" id="libelle" name="libelle"
                       value="<?= htmlspecialchars($libelle) ?>" required>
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
