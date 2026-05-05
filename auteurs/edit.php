<?php
require_once __DIR__ . '/../models/Auteur.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$auteurModel = new Auteur();
$row = $auteurModel->getById($id);

if (!$row) {
    header('Location: index.php');
    exit;
}

$errors = [];
$nom         = $row['nom'];
$prenom      = $row['prenom'];
$nationalite = $row['nationalite'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom']         ?? '');
    $prenom      = trim($_POST['prenom']      ?? '');
    $nationalite = trim($_POST['nationalite'] ?? '');

    if ($nom === '')         $errors[] = 'Le nom est obligatoire.';
    if ($prenom === '')      $errors[] = 'Le prénom est obligatoire.';
    if ($nationalite === '') $errors[] = 'La nationalité est obligatoire.';

    if (empty($errors)) {
        if ($auteurModel->update($id, $nom, $prenom, $nationalite)) {
            header('Location: index.php?success=updated');
            exit;
        } else {
            $errors[] = 'Une erreur est survenue lors de la modification.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un auteur</title>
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
    <h1>Modifier l'Auteur #<?= $id ?></h1>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card" style="max-width:520px;">
        <form method="POST" action="edit.php?id=<?= $id ?>" novalidate>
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
                <button type="submit" class="btn btn-warning">✏️ Mettre à jour</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
