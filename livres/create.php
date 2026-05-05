<?php
require_once __DIR__ . '/../models/Livre.php';
require_once __DIR__ . '/../models/Auteur.php';
require_once __DIR__ . '/../models/Categorie.php';

$auteurs    = (new Auteur())->getAll();
$categories = (new Categorie())->getAll();

$errors      = [];
$titre       = '';
$isbn        = '';
$annee       = date('Y');
$quantite    = 1;
$auteur_id   = 0;
$categorie_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre']        ?? '');
    $isbn         = trim($_POST['isbn']         ?? '');
    $annee        = (int)($_POST['annee']       ?? 0);
    $quantite     = (int)($_POST['quantite']    ?? 0);
    $auteur_id    = (int)($_POST['auteur_id']   ?? 0);
    $categorie_id = (int)($_POST['categorie_id']?? 0);

    if ($titre === '')         $errors[] = 'Le titre est obligatoire.';
    if ($isbn === '')          $errors[] = 'L\'ISBN est obligatoire.';
    if ($annee < 1000 || $annee > (int)date('Y') + 1)
                               $errors[] = 'L\'année est invalide.';
    if ($quantite < 0)         $errors[] = 'La quantité doit être positive ou nulle.';
    if ($auteur_id <= 0)       $errors[] = 'Veuillez choisir un auteur.';
    if ($categorie_id <= 0)    $errors[] = 'Veuillez choisir une catégorie.';

    if (empty($errors)) {
        $livre = new Livre();
        if ($livre->create($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id)) {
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
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <span class="brand">📚 Bibliothèque</span>
    <a href="../index.php">Accueil</a>
    <a href="index.php" class="active">Livres</a>
    <a href="../auteurs/index.php">Auteurs</a>
    <a href="../categories/index.php">Catégories</a>
</nav>

<div class="container">
    <h1>Ajouter un Livre</h1>

    <?php if (empty($auteurs)): ?>
        <div class="alert alert-error">
            ⚠️ Aucun auteur trouvé.
            <a href="../auteurs/create.php">Ajouter un auteur d'abord</a>.
        </div>
    <?php endif; ?>

    <?php if (empty($categories)): ?>
        <div class="alert alert-error">
            ⚠️ Aucune catégorie trouvée.
            <a href="../categories/create.php">Ajouter une catégorie d'abord</a>.
        </div>
    <?php endif; ?>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card" style="max-width:560px;">
        <form method="POST" action="create.php" novalidate>

            <div class="form-group">
                <label for="titre">Titre <span style="color:red">*</span></label>
                <input type="text" id="titre" name="titre"
                       value="<?= htmlspecialchars($titre) ?>" required>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN <span style="color:red">*</span></label>
                <input type="text" id="isbn" name="isbn"
                       value="<?= htmlspecialchars($isbn) ?>" required>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div class="form-group">
                    <label for="annee">Année <span style="color:red">*</span></label>
                    <input type="number" id="annee" name="annee"
                           value="<?= $annee ?>" min="1000" max="<?= date('Y') + 1 ?>" required>
                </div>

                <div class="form-group">
                    <label for="quantite">Quantité <span style="color:red">*</span></label>
                    <input type="number" id="quantite" name="quantite"
                           value="<?= $quantite ?>" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="auteur_id">Auteur <span style="color:red">*</span></label>
                <select id="auteur_id" name="auteur_id" required>
                    <option value="0">-- Choisir un auteur --</option>
                    <?php foreach ($auteurs as $a): ?>
                        <option value="<?= $a['id'] ?>"
                            <?= $auteur_id === $a['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie <span style="color:red">*</span></label>
                <select id="categorie_id" name="categorie_id" required>
                    <option value="0">-- Choisir une catégorie --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $categorie_id === $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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
