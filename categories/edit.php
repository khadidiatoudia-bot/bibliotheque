<?php
require_once __DIR__ . '/../models/Categorie.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$catModel = new Categorie();
$row = $catModel->getById($id);

if (!$row) {
    header('Location: index.php');
    exit;
}

$errors  = [];
$libelle = $row['libelle'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');

    if ($libelle === '') $errors[] = 'Le libellé est obligatoire.';

    if (empty($errors)) {
        if ($catModel->update($id, $libelle)) {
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
    <title>Modifier une catégorie</title>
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
    <h1>Modifier la Catégorie #<?= $id ?></h1>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card" style="max-width:420px;">
        <form method="POST" action="edit.php?id=<?= $id ?>" novalidate>
            <div class="form-group">
                <label for="libelle">Libellé <span style="color:red">*</span></label>
                <input type="text" id="libelle" name="libelle"
                       value="<?= htmlspecialchars($libelle) ?>" required>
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
