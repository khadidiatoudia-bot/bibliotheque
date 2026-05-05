<?php
require_once __DIR__ . '/../models/Categorie.php';

$categorie  = new Categorie();
$categories = $categorie->getAll();

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Catégories</title>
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
    <h1>Gestion des Catégories</h1>

    <?php if ($success === 'created'): ?>
        <div class="alert alert-success">✅ Catégorie ajoutée avec succès.</div>
    <?php elseif ($success === 'updated'): ?>
        <div class="alert alert-success">✅ Catégorie modifiée avec succès.</div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-success">✅ Catégorie supprimée avec succès.</div>
    <?php elseif ($error === 'delete'): ?>
        <div class="alert alert-error">❌ Impossible de supprimer cette catégorie.</div>
    <?php endif; ?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h2>Liste des catégories (<?= count($categories) ?>)</h2>
            <a href="create.php" class="btn btn-success">+ Ajouter une catégorie</a>
        </div>

        <?php if (empty($categories)): ?>
            <p style="color:#888;text-align:center;padding:2rem 0;">Aucune catégorie enregistrée.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Libellé</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['libelle']) ?></td>
                            <td style="text-align:center;">
                                <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-warning">✏️ Modifier</a>
                                <a href="delete.php?id=<?= $c['id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Supprimer cette catégorie ?')">🗑️ Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
