<?php
require_once __DIR__ . '/../models/Auteur.php';

$auteur  = new Auteur();
$auteurs = $auteur->getAll();

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Auteurs</title>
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
    <h1>Gestion des Auteurs</h1>

    <?php if ($success === 'created'): ?>
        <div class="alert alert-success">✅ Auteur ajouté avec succès.</div>
    <?php elseif ($success === 'updated'): ?>
        <div class="alert alert-success">✅ Auteur modifié avec succès.</div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-success">✅ Auteur supprimé avec succès.</div>
    <?php elseif ($error === 'delete'): ?>
        <div class="alert alert-error">❌ Impossible de supprimer cet auteur.</div>
    <?php endif; ?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h2>Liste des auteurs (<?= count($auteurs) ?>)</h2>
            <a href="create.php" class="btn btn-success">+ Ajouter un auteur</a>
        </div>

        <?php if (empty($auteurs)): ?>
            <p style="color:#888;text-align:center;padding:2rem 0;">Aucun auteur enregistré.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Nationalité</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auteurs as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['nom']) ?></td>
                            <td><?= htmlspecialchars($a['prenom']) ?></td>
                            <td><?= htmlspecialchars($a['nationalite']) ?></td>
                            <td style="text-align:center;">
                                <a href="edit.php?id=<?= $a['id'] ?>" class="btn btn-warning">✏️ Modifier</a>
                                <a href="delete.php?id=<?= $a['id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Supprimer cet auteur ?')">🗑️ Supprimer</a>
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
