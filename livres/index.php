<?php
require_once __DIR__ . '/../models/Livre.php';

$livre  = new Livre();
$livres = $livre->getAll();

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Livres</title>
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
    <h1>Gestion des Livres</h1>

    <?php if ($success === 'created'): ?>
        <div class="alert alert-success">✅ Livre ajouté avec succès.</div>
    <?php elseif ($success === 'updated'): ?>
        <div class="alert alert-success">✅ Livre modifié avec succès.</div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-success">✅ Livre supprimé avec succès.</div>
    <?php elseif ($error === 'delete'): ?>
        <div class="alert alert-error">❌ Impossible de supprimer ce livre.</div>
    <?php endif; ?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h2>Catalogue (<?= count($livres) ?> livre<?= count($livres) > 1 ? 's' : '' ?>)</h2>
            <a href="create.php" class="btn btn-success">+ Ajouter un livre</a>
        </div>

        <?php if (empty($livres)): ?>
            <p style="color:#888;text-align:center;padding:2rem 0;">Aucun livre enregistré.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>ISBN</th>
                        <th>Année</th>
                        <th>Qté</th>
                        <th>Auteur</th>
                        <th>Catégorie</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $l): ?>
                        <tr>
                            <td><?= $l['id'] ?></td>
                            <td><?= htmlspecialchars($l['titre']) ?></td>
                            <td><?= htmlspecialchars($l['isbn']) ?></td>
                            <td><?= $l['annee'] ?></td>
                            <td><?= $l['quantite'] ?></td>
                            <td><?= htmlspecialchars($l['auteur_nom'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($l['categorie_nom'] ?? '—') ?></td>
                            <td style="text-align:center;white-space:nowrap;">
                                <a href="edit.php?id=<?= $l['id'] ?>" class="btn btn-warning">✏️ Modifier</a>
                                <a href="delete.php?id=<?= $l['id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Supprimer ce livre ?')">🗑️ Supprimer</a>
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
